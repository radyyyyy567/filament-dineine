<?php

namespace App\Filament\Resources\StockResource\Pages;

use App\Filament\Resources\StockResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStocks extends ListRecords
{
    protected static string $resource = StockResource::class;

    public function getTitle(): string
    {
        return 'Stok'; // Misalnya, ini akan menggantikan "Orders" atau "Daftar Pesanan"
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah Data Stok'),
        ];
    }
}
