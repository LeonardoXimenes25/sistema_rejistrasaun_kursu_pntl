<?php

namespace App\Filament\Resources\KursuReportResource\Pages;

use App\Filament\Resources\KursuReportResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateKursuReport extends CreateRecord
{
    protected static string $resource = KursuReportResource::class;

       protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
