<?php

namespace App\Filament\Resources\PolisiaReportResource\Pages;

use App\Filament\Resources\PolisiaReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPolisiaReport extends EditRecord
{
    protected static string $resource = PolisiaReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
