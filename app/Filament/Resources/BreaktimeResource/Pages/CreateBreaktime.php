<?php

namespace App\Filament\Resources\BreaktimeResource\Pages;

use App\Filament\Resources\BreaktimeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateBreaktime extends CreateRecord
{

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return '/admin/info'; // your desired route
    }

    

    protected static string $resource = BreaktimeResource::class;
}
