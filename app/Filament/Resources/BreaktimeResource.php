<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BreaktimeResource\Pages;
use App\Filament\Resources\BreaktimeResource\RelationManagers;
use App\Models\Breaktime;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BreaktimeResource extends Resource
{
    protected static ?string $model = Breaktime::class;


    
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')
                ->label('Karyawan')
                ->required()
                ->maxLength(255),
    
            TimePicker::make('start_time')
                ->required()
                ->label('Start Time'),
    
            TimePicker::make('end_time')
                ->required()
                ->label('End Time'),
    
            DatePicker::make('day')
                ->required()
                ->label('Day'),
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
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
            'index' => Pages\ListBreaktimes::route('/'),
            'create' => Pages\CreateBreaktime::route('/create'),
            'edit' => Pages\EditBreaktime::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
