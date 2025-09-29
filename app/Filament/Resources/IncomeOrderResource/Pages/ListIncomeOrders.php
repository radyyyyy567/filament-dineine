<?php

namespace App\Filament\Resources\IncomeOrderResource\Pages;

use App\Filament\Resources\IncomeOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIncomeOrders extends ListRecords
{
    protected static string $resource = IncomeOrderResource::class;

   public function getTitle(): string
    {
        return 'Laporan Penjualan'; // 👈 custom page title
    }

}
