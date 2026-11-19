<?php

namespace App\Filament\Widgets;

use App\Support\Rekap;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class RasaTerlarisChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Rasa terlaris';

    protected static ?int $sort = 4;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        [$dari, $sampai] = Rekap::rentang($this->pageFilters);
        $rasa = Rekap::cupPerRasa($dari, $sampai);

        return [
            'datasets' => [
                [
                    'label' => 'Cup terjual',
                    'data' => $rasa->map(fn ($c) => (int) $c)->values()->all(),
                    'backgroundColor' => '#10233A',
                    'borderRadius' => 4,
                ],
            ],
            'labels' => $rasa->keys()->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
        ];
    }
}