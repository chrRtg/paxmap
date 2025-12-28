<?php

namespace App\Filament\Widgets;

use App\Models\Pdgalleryimage;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Filament\Widgets\ChartWidget;

class PdgalleryimageChart extends ChartWidget
{
    protected static ?string $heading = 'New Images';
    protected static ?string $maxHeight = '200px';

    protected function getData(): array
    {
        $data = Trend::model(Pdgalleryimage::class)
        ->between(
            start: now()->subDays(120),
            end: now()->today(),
        )
        ->perWeek()
        ->count();

    return [
        'datasets' => [
            [
                'label' => 'Images',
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
