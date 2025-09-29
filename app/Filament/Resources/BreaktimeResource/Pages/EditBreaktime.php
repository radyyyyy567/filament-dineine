<?php

namespace App\Filament\Resources\BreaktimeResource\Pages;

use App\Filament\Resources\BreaktimeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBreaktime extends EditRecord
{
    protected static string $resource = BreaktimeResource::class;

     protected function getRedirectUrl(): string
    {
        return '/admin/info'; // your desired route
    }
    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
