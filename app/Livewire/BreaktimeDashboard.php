<?php

namespace App\Livewire;

use App\Models\Breaktime;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\TableComponent;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class BreaktimeDashboard extends TableComponent
{
    use Tables\Concerns\InteractsWithTable;

    public $selectedDate;

    public function mount($selectedDate = null)
    {
        $this->selectedDate = $selectedDate ?? now()->toDateString();
    }

    public function updatedSelectedDate()
    {
        $this->resetTable(); // Refresh table when date changes
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
     
->query(
    function () {
        // Look for the next upcoming shift
        $nextShift = Breaktime::where('day', '>=', now())
            ->orderBy('day', 'asc')
            ->first();

        if ($nextShift) {
            return Breaktime::where('id', $nextShift->id);
        }

        // Otherwise, get the latest past shift
        $lastShift = Breaktime::where('day', '<', now())
            ->orderBy('day', 'desc')
            ->first();

        if ($lastShift) {
            return Breaktime::where('id', $lastShift->id);
        }

        // If no records at all
        return Breaktime::query()->whereRaw('1=0');
    }
)


            ->columns([
                TextColumn::make('day')
                    ->label('Tanggal')
                    ->sortable()
                    ->date('d M Y'), // You can customize this format

                TextColumn::make('name')
                    ->label('Karyawan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('start_time')
                    ->label('Dari Jam')
                    ->sortable()->time(),

                TextColumn::make('end_time')
                    ->label('Sampai Jam')
                    ->sortable()->time(),
            ])->defaultSort('day', 'ascending')
            ->paginated(false)
            ->filters([
                Filter::make('created_at')
                    ->label('Filter Tanggal Dibuat')
                    ->form([
                        DatePicker::make('created_from')->label('Dari Tanggal'),
                        DatePicker::make('created_until')->label('Sampai Tanggal'),
                    ])
                    ->query(
                        fn(Builder $query, array $data): Builder =>
                        $query
                            ->when($data['created_from'], fn($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['created_until'], fn($q, $date) => $q->whereDate('created_at', '<=', $date))
                    ),

                Filter::make('day')
                    ->label('Filter Hari/Tanggal Breaktime (Range)')
                    ->form([
                        DatePicker::make('day_from')->label('Dari Hari'),
                        DatePicker::make('day_until')->label('Sampai Hari'),
                    ])
                    ->query(
                        fn(Builder $query, array $data): Builder =>
                        $query
                            ->when($data['day_from'], fn($q, $date) => $q->whereDate('day', '>=', $date))
                            ->when($data['day_until'], fn($q, $date) => $q->whereDate('day', '<=', $date))
                    ),

                // ✅ New exact date filter
                Filter::make('exact_day')
                    ->label('Filter Tanggal (Tepat)')
                    ->form([
                        DatePicker::make('day')
                            ->label('Tanggal')
                            ->placeholder('Pilih tanggal'),
                    ])
                    ->query(
                        fn(Builder $query, array $data): Builder =>
                        $query->when($data['day'], fn($q, $date) => $q->whereDate('day', $date))
                    ),

                Filter::make('today')
                    ->label('Hari Ini')
                    ->query(fn(Builder $query): Builder => $query->whereDate('day', Carbon::today()))
                    ->toggle(),

                Filter::make('this_week')
                    ->label('Minggu Ini')
                    ->query(
                        fn(Builder $query): Builder =>
                        $query->whereBetween('day', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                    )
                    ->toggle(),

                Filter::make('this_month')
                    ->label('Bulan Ini')
                    ->query(
                        fn(Builder $query): Builder =>
                        $query->whereMonth('day', Carbon::now()->month)
                            ->whereYear('day', Carbon::now()->year)
                    )
                    ->toggle(),
            ])
            ->striped();
    }

    public function render()
    {
        return view('livewire.breaktime-dashboard');
    }
}
