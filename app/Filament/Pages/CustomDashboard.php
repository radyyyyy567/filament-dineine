<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\ListMenuWidget;

use Filament\Pages\Page;

class CustomDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    public static function shouldRegisterNavigation(): bool
{
    // Example: Only register if the user is an admin
    return false;
}
    protected static string $view = 'filament.pages.custom-dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            ListMenuWidget::class            
        ];
    }
}
