<?php

namespace App\Filament\Widgets;

use App\Support\Rekap;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class CupPerUkuranChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Cup per ukuran';

    protected static ?int $sort = 3;

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        [$dari, $sampai] = Rekap::rentang($this->pageFilters);
        $cup = Rekap::cupPerUkuran($dari, $sampai);

        $ukuran = ['Small', 'Medium', 'Jumbo'];

        return [
            'datasets' => [
                [
                    'data' => array_map(fn ($u) => (int) ($cup[$u] ?? 0), $ukuran),
                    'backgroundColor' => ['#9CC3DB', '#10233A', '#F2A900'],
                    'borderWidth' => 0,
                ],
            ],
            'labels' => $ukuran,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => ['display' => false],
                'y' => ['display' => false],
            ],
        ];
    }
}