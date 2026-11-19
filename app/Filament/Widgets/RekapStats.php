<?php

namespace App\Filament\Widgets;

use App\Support\Rekap;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RekapStats extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        [$dari, $sampai] = Rekap::rentang($this->pageFilters);

        $kotor = Rekap::labaKotor($dari, $sampai);
        $biaya = Rekap::biayaOperasional($dari, $sampai);
        $bersih = $kotor - $biaya;

        $ramai = Rekap::haribRamai($dari, $sampai);

        return [
            Stat::make('Laba kotor', Rekap::rupiah($kotor))
                ->description(Rekap::jumlahNota($dari, $sampai) . ' nota, ' . Rekap::totalCup($dari, $sampai) . ' cup terjual'),

            Stat::make('Biaya operasional', Rekap::rupiah($biaya))
                ->description('Total pengeluaran periode ini'),

            Stat::make('Laba bersih', Rekap::rupiah($bersih))
                ->description($bersih >= 0 ? 'Laba kotor dikurangi biaya' : 'Biaya melebihi penjualan')
                ->color($bersih >= 0 ? 'success' : 'danger'),

            Stat::make(
                'Hari paling ramai',
                $ramai ? ucfirst(\Carbon\Carbon::parse($ramai->hari)->locale('id')->isoFormat('dddd')) : '-'
            )
                ->description($ramai
                    ? $ramai->cup . ' cup pada ' . \Carbon\Carbon::parse($ramai->hari)->locale('id')->isoFormat('D MMM')
                    : 'Belum ada penjualan'),
        ];
    }
}