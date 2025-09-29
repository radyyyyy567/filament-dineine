<?php
namespace App\Livewire;

use App\Models\Breaktime;
use Carbon\Carbon;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\TableComponent;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Livewire\Component;
use Illuminate\Database\Eloquent\Builder;

class BreaktimesTable extends TableComponent
{
    use Tables\Concerns\InteractsWithTable;

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->query(
                Breaktime::query()
                    ->whereDate('day', '>=', now()->toDateString())
            )
            ->columns([
                TextColumn::make('day')
                    ->label('Hari/Tanggal')
                    ->formatStateUsing(
                        fn($state) =>
                        Carbon::parse($state)->locale('id')->translatedFormat('l d F Y')
                    )->sortable()->searchable(),
                TextColumn::make('name')->label('Karyawan'),
                TextColumn::make('start_time')->label('Dari Jam')->time(),
                TextColumn::make('end_time')->label('Sampai Jam')->time(),
                TextColumn::make('user.name')->label('Dibuat Oleh'),
            ])
           ->filters([
    Filter::make('created_at')
        ->label('Filter Tanggal Dibuat')
        ->form([
            DatePicker::make('created_from')->label('Dari Tanggal'),
            DatePicker::make('created_until')->label('Sampai Tanggal'),
        ])
        ->query(fn (Builder $query, array $data): Builder =>
            $query
                ->when($data['created_from'], fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                ->when($data['created_until'], fn ($q, $date) => $q->whereDate('created_at', '<=', $date))
        ),

    Filter::make('day')
        ->label('Filter Hari/Tanggal Breaktime (Range)')
        ->form([
            DatePicker::make('day_from')->label('Dari Hari'),
            DatePicker::make('day_until')->label('Sampai Hari'),
        ])
        ->query(fn (Builder $query, array $data): Builder =>
            $query
                ->when($data['day_from'], fn ($q, $date) => $q->whereDate('day', '>=', $date))
                ->when($data['day_until'], fn ($q, $date) => $q->whereDate('day', '<=', $date))
        ),

    // ✅ New exact date filter
    Filter::make('exact_day')
        ->label('Filter Tanggal (Tepat)')
        ->form([
            DatePicker::make('day')
                ->label('Tanggal')
                ->placeholder('Pilih tanggal'),
        ])
        ->query(fn (Builder $query, array $data): Builder =>
            $query->when($data['day'], fn ($q, $date) => $q->whereDate('day', $date))
        ),

    Filter::make('today')
        ->label('Hari Ini')
        ->query(fn (Builder $query): Builder => $query->whereDate('day', Carbon::today()))
        ->toggle(),

    Filter::make('this_week')
        ->label('Minggu Ini')
        ->query(fn (Builder $query): Builder =>
            $query->whereBetween('day', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
        )
        ->toggle(),

    Filter::make('this_month')
        ->label('Bulan Ini')
        ->query(fn (Builder $query): Builder =>
            $query->whereMonth('day', Carbon::now()->month)
                  ->whereYear('day', Carbon::now()->year)
        )
        ->toggle(),
])

            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-m-pencil-square')
                    ->url(fn ($record) => route('filament.admin.resources.breaktimes.edit', $record))
                    ->openUrlInNewTab(false),
            ])
            ->defaultSort('day', 'desc') // Sort by day descending by default
            ->emptyStateHeading('Tidak ada data breaktime')
            ->emptyStateDescription('Belum ada data breaktime yang tersedia atau sesuai dengan filter yang dipilih.');
    }

    public function render()
    {
        return view('livewire.breaktimes-table');
    }
}