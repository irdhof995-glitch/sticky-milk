<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        // Ganti dengan varian rasa asli Sticky Milk bila perlu. Harga hanya contoh.
        $varian = ['Original', 'Cokelat', 'Taro', 'Matcha', 'Mangga', 'Stroberi'];

        $hargaPerUkuran = [
            'Small' => 8000,
            'Medium' => 11000,
            'Jumbo' => 14000,
        ];

        foreach ($varian as $rasa) {
            foreach ($hargaPerUkuran as $ukuran => $harga) {
                Produk::updateOrCreate(
                    ['varian_rasa' => $rasa, 'ukuran_cup' => $ukuran],
                    ['harga' => $harga],
                );
            }
        }
    }
}
