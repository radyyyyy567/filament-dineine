<?php

namespace App\Filament\Resources\StockinResource\Pages;

use App\Filament\Resources\StockinResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStockins extends ListRecords
{
    protected static string $resource = StockinResource::class;

 public function getTitle(): string
    {
        return 'Stok Masuk'; // Misalnya, ini akan menggantikan "Orders" atau "Daftar Pesanan"
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label("Tambah Stok Masuk"),
        ];
    }
}
