<?php

namespace App\Livewire;

use App\Models\Shiftnight;
use Carbon\Carbon;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Livewire\Component;
use Filament\Tables\TableComponent;


class ShiftNightsTable extends TableComponent implements HasTable
{
    protected static ?string $model=Shiftnight::class;


    use InteractsWithTable;

    public function table(Table $table): Table
    {
        return $table
            ->query(Shiftnight::query())
            ->selectable(false)
            ->columns([
                
                TextColumn::make('day')
                    ->label('Hari/Tanggal')
                    ->formatStateUsing(
                        fn($state) =>
                        Carbon::parse($state)->locale('id')->translatedFormat('l d F Y')
                    )->sortable()->searchable(),
                TextColumn::make('stiwed'),
                TextColumn::make('tray'),
                TextColumn::make('tong_sampah'),
                TextColumn::make('inventaris'),
                TextColumn::make('pondok_a'),
                TextColumn::make('bar'),
                TextColumn::make('off'),
                TextColumn::make('user.name')->label('Dibuat Oleh'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-m-pencil-square')
                    ->url(fn ($record) => route('filament.admin.resources.shifts.edit', $record)) // or change route name if different
                    ->openUrlInNewTab(false), // optional
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    
        public function render()
    {
        return view('livewire.shiftnights-table');
    }

    /**
     * @inheritDoc
     */
    public function makeFilamentTranslatableContentDriver(): \Filament\Support\Contracts\TranslatableContentDriver|null {
        return null;
    }
}
