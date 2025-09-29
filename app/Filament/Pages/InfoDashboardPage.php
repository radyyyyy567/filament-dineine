<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class InfoDashboardPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static string $view = 'filament.pages.info-dashboard-page';

    public string $selectedDate = '';

    public function mount(): void
    {
        $this->selectedDate = now()->toDateString();
    }


    
}
