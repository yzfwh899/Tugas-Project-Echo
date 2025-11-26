<?php

namespace App\Providers;

use Filament\Support\Facades\FilamentAsset;
use Filament\Panel;
use Filament\PanelProvider;

class FilamentServiceProvider extends PanelProvider
{
    /**
     * Register services.
     */
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('user')
            ->path('user')
            ->default();
    }
}