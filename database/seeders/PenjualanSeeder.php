<?php

namespace Database\Seeders;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 13; $i >= 0; $i--) {
            $tanggal = now()->subDays($i)->startOfDay();

            $jumlahNota = $tanggal->isWeekend()
                ? random_int(18, 30)
                : random_int(6, 12);

            for ($n = 1; $n <= $jumlahNota; $n++) {
                $noNota = 'SM-'.$tanggal->format('ymd').'-'.str_pad((string) $n, 3, '0', STR_PAD_LEFT);
                $waktu = $tanggal->copy()->setTime(random_int(6, 11), random_int(0, 59));

                $produkIds = Produk::inRandomOrder()
                    ->limit(random_int(1, 3))
                    ->pluck('id');

                foreach ($produkIds as $produkId) {
                    Penjualan::factory()->create([
                        'no_nota' => $noNota,
                        'produk_id' => $produkId,
                        'tanggal' => $tanggal->toDateString(),
                        'created_at' => $waktu,
                        'updated_at' => $waktu,
                    ]);
                }
            }
        }
    }
}