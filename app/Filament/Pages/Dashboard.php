<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home'; // wajib, ini icon sidebar
    protected static ?string $navigationLabel = 'Dashboard';       // nama di sidebar
    protected static ?int $navigationSort = 1;                     // urutan di sidebar
    protected static string $view = 'filament.pages.dashboard';    // path view blade
}
