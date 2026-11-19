<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Rekap
{
    /**
     * Rentang tanggal dari filter dashboard.
     * Bila kosong, dipakai 7 hari terakhir sampai hari ini.
     */
    public static function rentang(?array $filter): array
    {
        $sampai = filled($filter['sampai'] ?? null)
            ? Carbon::parse($filter['sampai'])->startOfDay()
            : today();

        $dari = filled($filter['dari'] ?? null)
            ? Carbon::parse($filter['dari'])->startOfDay()
            : $sampai->copy()->subDays(6);

        if ($dari->gt($sampai)) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        return [$dari, $sampai];
    }

    public static function rupiah(int|float $angka): string
    {
        $tanda = $angka < 0 ? '-' : '';

        return $tanda . 'Rp ' . number_format(abs($angka), 0, ',', '.');
    }

    private static function penjualan(Carbon $dari, Carbon $sampai): Builder
    {
        return DB::table('penjualan')
            ->whereDate('penjualan.tanggal', '>=', $dari->toDateString())
            ->whereDate('penjualan.tanggal', '<=', $sampai->toDateString());
    }

    public static function labaKotor(Carbon $dari, Carbon $sampai): int
    {
        return (int) self::penjualan($dari, $sampai)->sum('total_harga');
    }

    public static function biayaOperasional(Carbon $dari, Carbon $sampai): int
    {
        return (int) DB::table('pengeluaran')
            ->whereDate('tanggal', '>=', $dari->toDateString())
            ->whereDate('tanggal', '<=', $sampai->toDateString())
            ->sum('nominal');
    }

    public static function jumlahNota(Carbon $dari, Carbon $sampai): int
    {
        return (int) self::penjualan($dari, $sampai)->distinct()->count('no_nota');
    }

    public static function totalCup(Carbon $dari, Carbon $sampai): int
    {
        return (int) self::penjualan($dari, $sampai)->sum('jumlah_cup');
    }

    /** Cup dan omzet per tanggal, diindeks dengan format Y-m-d. */
    public static function perHari(Carbon $dari, Carbon $sampai): Collection
    {
        return self::penjualan($dari, $sampai)
            ->selectRaw('DATE(penjualan.tanggal) as hari, SUM(penjualan.jumlah_cup) as cup, SUM(penjualan.total_harga) as omzet')
            ->groupBy('hari')
            ->get()
            ->keyBy('hari');
    }

    public static function haribRamai(Carbon $dari, Carbon $sampai): ?object
    {
        return self::perHari($dari, $sampai)->sortByDesc('cup')->first();
    }

    /** [Small => 12, Medium => 30, Jumbo => 8] */
    public static function cupPerUkuran(Carbon $dari, Carbon $sampai): Collection
    {
        return self::penjualan($dari, $sampai)
            ->join('produk', 'produk.id', '=', 'penjualan.produk_id')
            ->selectRaw('produk.ukuran_cup as nama, SUM(penjualan.jumlah_cup) as cup')
            ->groupBy('produk.ukuran_cup')
            ->pluck('cup', 'nama');
    }

    /** Rasa diurutkan dari yang paling laku. */
    public static function cupPerRasa(Carbon $dari, Carbon $sampai): Collection
    {
        return self::penjualan($dari, $sampai)
            ->join('produk', 'produk.id', '=', 'penjualan.produk_id')
            ->selectRaw('produk.varian_rasa as nama, SUM(penjualan.jumlah_cup) as cup')
            ->groupBy('produk.varian_rasa')
            ->orderByDesc('cup')
            ->pluck('cup', 'nama');
    }
}