<?php

namespace App\Filament\Resources\BreaktimeResource\Pages;

use App\Filament\Resources\BreaktimeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBreaktimes extends ListRecords
{
    protected static string $resource = BreaktimeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
