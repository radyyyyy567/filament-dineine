<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\MultiSelect;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Form;
use Filament\Navigation\NavigationItem;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;


class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Orders'; // Optional group

    protected static ?int $navigationSort = 0;

    public static function getBreadcrumb(): string
    {
        return 'Pesanan'; // 👈 replaces "Users" in breadcrumbs
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('view_any_order');
    }

    public static function getNavigationItems(): array
    {
        return [
            // All orders link
            NavigationItem::make()
                ->label('Semua Pesanan')
                ->icon('heroicon-o-list-bullet')
                ->url(static::getUrl('index')),

            // Pending orders link
            NavigationItem::make()
                ->label('Pesanan Pending')
                ->icon('heroicon-o-clock')
                ->url(static::getUrl('pending')),

            // Success orders link
            NavigationItem::make()
                ->label('Pesanan Selesai')
                ->icon('heroicon-o-check-circle')
                ->url(static::getUrl('success')),
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // MultiSelect::make('menu_ids')
                //     ->relationship('user', 'name')
                //     ->searchable()
                //     ->required(),
                TextInput::make('total_price')->numeric()->required(),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'done' => 'Done',
                        'cancel' => 'Cancel',
                    ])
                    ->default('pending'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $currentRoute = request()->route()->getName();
        $isPendingPage = str_contains($currentRoute, 'pending');

        $columns = [
            TextColumn::make('kode')->label("Nomor Pesanan"),
            TextColumn::make('no_table')->label("Nomor Meja"),
            TextColumn::make('user.name')->label('Waitress'),
            TextColumn::make('total_price')->money('IDR'),
            TextColumn::make('description')->label('Catatan'),
        ];
        if (!$isPendingPage) {
            $columns = array_merge($columns, [
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn(string $state) => ucfirst($state))
                    ->color(fn(string $state): string => match ($state) {
                        'done' => 'success',
                        'cancel' => 'danger',
                        'pending' => 'warning',
                        default => 'gray',
                    }),
                ViewColumn::make('item')
                    ->label('Items')
                    ->view('tables.columns.item-live'),
            ]);
        } else {
            $columns = array_merge($columns, [
                ViewColumn::make('item')
                    ->label('Items')
                    ->view('tables.columns.item-checkboxes-live'),
            ]);
        }
        return $table
            ->modifyQueryUsing(function (Builder $query) use ($isPendingPage) {

                if ($isPendingPage) {
                    return $query->where('status', 'pending')->orderByDesc('created_at');
                }

                // For 'index' (all orders), don't filter by status
                return $query->orderByDesc('created_at');
            })
            ->recordUrl(null)


            ->columns($columns)
            ->filters([
                //
            ])
            ->actions([
                // Done button - only show on pending page
                Tables\Actions\Action::make(name: 'order_done')
                    ->label('Done')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(function ($record) { return $record->status === 'pending'; })
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $items = json_decode($record->item, true);
                        

                        foreach ($items as $index => $item) {
                            if (!($item['checked'] ?? false)) {
                                $menu = \App\Models\Menu::where('name', $item['name'])->first();
                                unset($items[$index]); 
                                if ($menu) {
                                    $menu->increment('quantity', amount: $item['qty']);
                                }
                            }
                        }

                        
                            $record->status = 'done';
                            $record->item = json_encode($items);
                            $record->total_price = $record->temp_price ?? 0;
                            $record->save();
                            return redirect()->route('filament.admin.resources.orders.index');
                        
                    }),


                Tables\Actions\Action::make(name: 'cancel_item')
                    ->label('Cancel Item')
                    ->icon('heroicon-o-x-circle')
                    ->color(color: 'danger')
                    ->visible(function ($record) { return $record->status === 'pending'; })
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $items = json_decode($record->item, true);
                        $updated = false;

                        foreach ($items as $index => $item) {
                            if (!($item['checked'] ?? false)) {
                                $items[$index]['checked'] = true;
                                $menu = \App\Models\Menu::where('name', $item['name'])->first();
                                if ($menu) {
                                    $menu->increment('quantity', amount: $item['qty']);
                                }
                                $updated = true;
                            }
                        }

                        if ($updated) {
                            $record->item = json_encode($items);
                            $allCancelled = collect($items)->every(fn($item) => $item['checked'] ?? false);
                            if ($allCancelled) {
                                $record->status = 'cancel';
                            }
                            $record->save();

                            // Redirect to main orders page if status changed to cancel
                            if ($allCancelled) {
                                return redirect()->route('filament.admin.resources.orders.index');
                            }
                        }
                    }),

                Tables\Actions\Action::make('customEdit')
                    ->label('Tambah Order')
                    ->url(fn(Order $record) => OrderResource::getUrl('create', ['recordId' => $record->id]))
                    ->disabled(fn(Order $record) => $record->status !== 'pending')
                    ->color(fn(Order $record) => $record->status === 'pending' ? 'primary' : 'gray')
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'pending' => Pages\PendingOrders::route('/pending'),
            'success' => Pages\CompletedOrders::route('/success'),
            'create' => Pages\MakeOrderPage::route('/make/{recordId?}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}