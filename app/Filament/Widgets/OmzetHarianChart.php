<?php

namespace App\Filament\Widgets;

use App\Support\Rekap;
use Carbon\CarbonPeriod;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class OmzetHarianChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Omzet per hari';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        [$dari, $sampai] = Rekap::rentang($this->pageFilters);
        $perHari = Rekap::perHari($dari, $sampai);

        $label = [];
        $omzet = [];

        foreach (CarbonPeriod::create($dari, $sampai) as $tanggal) {
            $label[] = $tanggal->copy()->locale('id')->isoFormat('ddd D');
            $omzet[] = (int) ($perHari[$tanggal->toDateString()]->omzet ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Omzet (Rp)',
                    'data' => $omzet,
                    'backgroundColor' => '#F2A900',
                    'borderRadius' => 4,
                ],
            ],
            'labels' => $label,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
        ];
    }
}