<?php

namespace App\Filament\Resources\KursuReportResource\Pages;

use App\Filament\Resources\KursuReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKursuReport extends EditRecord
{
    protected static string $resource = KursuReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
