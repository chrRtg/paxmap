<?php

namespace App\Filament\Widgets;

use App\Models\Pdlocation;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Filament\Widgets\ChartWidget;

class PdlocationChart extends ChartWidget
{
    protected static ?string $heading = 'New Locations';
    protected static ?string $maxHeight = '200px';

    protected function getData(): array
    {
        $data = Trend::model(Pdlocation::class)
        ->between(
            start: now()->subDays(120),
            end: now()->today(),
        )
        ->perWeek()
        ->count();
 
    return [
        'datasets' => [
            [
                'label' => 'Locations',
                'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
            ],
        ],
        'labels' => $data->map(fn (TrendValue $value) => $value->date),
    ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
