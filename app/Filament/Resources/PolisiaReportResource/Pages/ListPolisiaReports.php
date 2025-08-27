<?php

namespace App\Filament\Resources\PolisiaReportResource\Pages;

use App\Filament\Resources\PolisiaReportResource;
use Filament\Resources\Pages\ListRecords;

class ListPolisiaReports extends ListRecords
{
    protected static string $resource = PolisiaReportResource::class;

    // Tidak perlu header actions di sini; kita pakai headerActions() di Resource->table()
}
