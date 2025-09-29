<?php

namespace App\Livewire;

use App\Models\Breaktime;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Livewire\Component;
use App\Models\Shift;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Filament\Tables\TableComponent;
use Illuminate\Database\Eloquent\Builder;
class ShiftDashboard extends TableComponent
{
    use InteractsWithTable;

    public $selectedDate;

    protected static ?string $model = Shift::class;

    public function mount(): void
    {
        $this->selectedDate = now()->format('Y-m-d');
    }

    public function table(Table $table): Table
    {
        
        return $table
        
            ->query(
    function () {
        // Look for the next upcoming shift
        $nextShift = Shift::where('day', '>=', now())
            ->orderBy('day', 'asc')
            ->first();

        if ($nextShift) {
            return Shift::where('id', $nextShift->id);
        }

        // Otherwise, get the latest past shift
        $lastShift = Shift::where('day', '<', now())
            ->orderBy('day', 'desc')
            ->first();

        if ($lastShift) {
            return Shift::where('id', $lastShift->id);
        }

        // If no records at all
        return Shift::query()->whereRaw('1=0');
    }
)

            ->columns(components: [

                TextColumn::make('day')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('stiwed'),
                TextColumn::make('tray'),
                TextColumn::make('tong_sampah'),
                TextColumn::make('inventaris'),
                TextColumn::make('kain_lap_waiters'),
                TextColumn::make('mushola'),
                TextColumn::make('clear_up_pondok'),
                TextColumn::make('lap_piring_dapur'),
                TextColumn::make('tas'),
                TextColumn::make('mematikan_lampu'),
                TextColumn::make('pondok_a'),
                TextColumn::make('pondok_b'),
                TextColumn::make('pondok_c'),
                TextColumn::make('pondok_d'),
                TextColumn::make('bar'),
                TextColumn::make('off'),
            ])->defaultSort('day', 'ascending')
            ->selectable(false)
            ->striped()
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

            ->paginated(false);
    }

    public function render()
    {
        return view('livewire.shift-dashboard');
    }

    public function makeFilamentTranslatableContentDriver(): \Filament\Support\Contracts\TranslatableContentDriver|null
    {
        return null;
    }
}
