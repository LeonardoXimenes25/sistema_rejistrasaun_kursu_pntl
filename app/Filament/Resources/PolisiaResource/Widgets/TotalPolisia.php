<?php

namespace App\Filament\Resources\PolisiaResource\Widgets;

use Filament\Widgets\ChartWidget;

class TotalPolisia extends ChartWidget
{
    protected static ?string $heading = 'Chart';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
