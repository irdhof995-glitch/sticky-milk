<?php

namespace Database\Factories;

use App\Models\Pengeluaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengeluaran>
 */
class PengeluaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_biaya' => fake()->randomElement([
                'Es batu',
                'Cup dan sedotan',
                'Susu UHT tambahan',
                'Creamer tambahan',
            ]),
            'nominal' => fake()->numberBetween(10, 60) * 1000,
            'tanggal' => now()->toDateString(),
        ];
    }
}