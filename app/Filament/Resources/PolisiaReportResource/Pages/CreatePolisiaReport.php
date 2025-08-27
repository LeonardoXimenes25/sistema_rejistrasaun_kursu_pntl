<?php

namespace App\Filament\Resources\PolisiaReportResource\Pages;

use App\Filament\Resources\PolisiaReportResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePolisiaReport extends CreateRecord
{
    protected static string $resource = PolisiaReportResource::class;

       protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
