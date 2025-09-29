<?php

namespace App\Livewire;

use App\Models\Shiftnight;
use Carbon\Carbon;
use Livewire\Component;
use App\Models\Shift;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Filament\Tables\TableComponent;

class ShiftnightDashboard extends TableComponent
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
        $nextShift = Shiftnight::where('day', '>=', now())
            ->orderBy('day', 'asc')
            ->first();

        if ($nextShift) {
            return Shiftnight::where('id', $nextShift->id);
        }

        // Otherwise, get the latest past shift
        $lastShift = Shiftnight::where('day', '<', now())
            ->orderBy('day', 'desc')
            ->first();

        if ($lastShift) {
            return Shiftnight::where('id', $lastShift->id);
        }

        // If no records at all
        return Shiftnight::query()->whereRaw('1=0');
    }
)


            ->columns([   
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
            ->paginated(false);
    }

    public function render()
    {
        return view('livewire.shiftnight-dashboard');
    }

    public function makeFilamentTranslatableContentDriver(): \Filament\Support\Contracts\TranslatableContentDriver|null
    {
        return null;
    }
}
