<?php

namespace Database\Seeders;

use App\Models\Pengeluaran;
use Illuminate\Database\Seeder;

class PengeluaranSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 13; $i >= 0; $i--) {
            $tanggal = now()->subDays($i)->startOfDay();

            if (! $tanggal->isWeekend()) {
                continue;
            }

            $biayaTetap = [
                'Sewa lahan CFD' => 50000,
                'Kebersihan' => 10000,
                'Parkir' => 5000,
            ];

            foreach ($biayaTetap as $nama => $nominal) {
                Pengeluaran::factory()->create([
                    'nama_biaya' => $nama,
                    'nominal' => $nominal,
                    'tanggal' => $tanggal->toDateString(),
                ]);
            }

            Pengeluaran::factory()
                ->count(random_int(0, 2))
                ->create(['tanggal' => $tanggal->toDateString()]);
        }
    }
}