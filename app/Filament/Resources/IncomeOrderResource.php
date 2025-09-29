<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IncomeOrderResource\Pages;
use App\Filament\Resources\IncomeOrderResource\RelationManagers;
use App\Models\IncomeOrder;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IncomeOrderResource extends Resource
{
    protected static ?string $model = Order::class;
    
    public static function getBreadcrumb(): string
    {
        return 'Laporan Penjualan';
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('view_income');
    }

    public static function getTitle(): string
    {
        return 'Laporan Penjualan';
    }

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Laporan Penjualan';
    
    protected static ?int $navigationSort = 7;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Add your form components here if needed
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // Filter to only show completed orders for income reporting
            ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'done'))
            ->columns([
                TextColumn::make('user.name')
                    ->label('Waitress')
                    ->sortable()
                    ->searchable(),
                    
                TextColumn::make('total_price')
                    ->label('Total Harga')
                    ->money('IDR')
                    ->sortable()
                    ->summarize([
                        Sum::make()
                            ->label('Total Pendapatan')
                            ->money('IDR')
                    ]),
                    
                ViewColumn::make('item')
                    ->label('Items')
                    ->view('tables.columns.item-live'),
                    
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
                    
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->date('d/m/Y H:i')
                    ->sortable()
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Filter::make('month')
                    ->label('Filter by Month')
                    ->form([
                        Select::make('month')
                            ->options([
                                '01' => 'Januari',
                                '02' => 'Februari',
                                '03' => 'Maret',
                                '04' => 'April',
                                '05' => 'Mei',
                                '06' => 'Juni',
                                '07' => 'Juli',
                                '08' => 'Agustus',
                                '09' => 'September',
                                '10' => 'Oktober',
                                '11' => 'November',
                                '12' => 'Desember',
                            ])
                            ->label('Bulan')
                            ->placeholder('Pilih Bulan'),
                            
                        Select::make('year')
                            ->options(function () {
                                $currentYear = date('Y');
                                $years = [];
                                for ($i = $currentYear; $i >= $currentYear - 5; $i--) {
                                    $years[$i] = $i;
                                }
                                return $years;
                            })
                            ->label('Tahun')
                            ->placeholder('Pilih Tahun')
                            ->default(date('Y')),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['month'])) {
                            $query->whereMonth('created_at', $data['month']);
                        }
                        if (!empty($data['year'])) {
                            $query->whereYear('created_at', $data['year']);
                        }
                    }),
                    
                Filter::make('status')
                    ->label('Filter by Status')
                    ->form([
                        Select::make('status')
                            ->options([
                                'done' => 'Done',
                                'pending' => 'Pending',
                                'cancel' => 'Cancel',
                            ])
                            ->label('Status')
                            ->placeholder('Semua Status'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['status'])) {
                            $query->where('status', $data['status']);
                        }
                    }),
            ])
            ->actions([
                // Add actions if needed
            ])
            ->bulkActions([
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
            'index' => Pages\ListIncomeOrders::route('/'),
            'create' => Pages\CreateIncomeOrder::route('/create'),
            
            'edit' => Pages\EditIncomeOrder::route('/{record}/edit'),
        ];
    }
}