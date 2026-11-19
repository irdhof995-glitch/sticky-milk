<?php

namespace Database\Factories;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Penjualan>
 */
class PenjualanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'no_nota' => 'SM-'.now()->format('ymd').'-'.fake()->unique()->numerify('####'),
            'produk_id' => Produk::inRandomOrder()->value('id'),
            'jumlah_cup' => fake()->numberBetween(1, 3),
            'harga_satuan' => 0,
            'total_harga' => 0,
            'tanggal' => now()->toDateString(),
        ];
    }

    public function configure(): static
    {
        // Hitung harga satuan dan total dari produk yang dipilih
        return $this->afterMaking(function (Penjualan $penjualan) {
            $harga = Produk::whereKey($penjualan->produk_id)->value('harga');

            $penjualan->harga_satuan = $harga;
            $penjualan->total_harga = $harga * $penjualan->jumlah_cup;
        });
    }
}