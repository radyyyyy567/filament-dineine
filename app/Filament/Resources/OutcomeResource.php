<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OutcomeResource\Pages;
use App\Filament\Resources\OutcomeResource\RelationManagers;
use App\Models\Outcome;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OutcomeResource extends Resource
{
    protected static ?string $model = Outcome::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Pembelian';

    

    public static function getBreadcrumb(): string
    {
        return 'Pembelian'; // Misalnya, ini akan menggantikan "Orders" atau "Daftar Pesanan"
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema(components: [
              

                TextInput::make('deskripsi')
                    ->label('Deskripsi')
                    ->required()
                    ->maxLength(255),

                TextInput::make('jumlah')
                    ->label('Jumlah')
                    ->required()
                    ->maxLength(255),

                TextInput::make('harga')
                    ->label('Harga')
                    ->required()
                    ->maxLength(255),
                
            ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            
                TextColumn::make('deskripsi')->label('Deskripsi')->searchable(),
                TextColumn::make('jumlah')->label('Jumlah'),
                TextColumn::make('harga')->label('Harga'),
                TextColumn::make('created_at')->label('Tanggal')->dateTime(),
                TextColumn::make('user.name')
                    ->label('Dibeli Oleh')
                    ->description(fn(Outcome $record): string => $record->user->name ?? '')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListOutcomes::route('/'),
            'create' => Pages\CreateOutcome::route('/create'),
            'edit' => Pages\EditOutcome::route('/{record}/edit'),
        ];
    }
}
