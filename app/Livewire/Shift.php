<?php

namespace App\Livewire;

use Livewire\Component;

class Shift extends Component
{
    protected static ?string $model=Shift::class;


    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return $table
            ->query(Shift::query())
            ->selectable(false)
            ->columns([
                TextColumn::make('user.name')->label('Dibuat Oleh'),
                TextColumn::make('day')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('stiwed'),
                TextColumn::make('tray'),
                TextColumn::make('tong_sampah'),
                TextColumn::make('inventaris'),
                TextColumn::make('pondok_a'),
                TextColumn::make('bar'),
                TextColumn::make('off'),
                TextColumn::make('break_1'),
                TextColumn::make('break_2'),
                TextColumn::make('break_3'),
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

    
        public function render()
    {
        return view('livewire.shift-dashboard');
    }

    /**
     * @inheritDoc
     */
    public function makeFilamentTranslatableContentDriver(): \Filament\Support\Contracts\TranslatableContentDriver|null {
        return null;
    }
}
