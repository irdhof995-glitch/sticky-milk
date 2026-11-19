<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun pengembangan lokal (data samaran)
        User::firstOrCreate(
            ['email' => 'pemilik@stickymilk.test'],
            ['name' => 'Pemilik Sticky Milk', 'password' => 'password'],
        );

        $this->call([
            ProdukSeeder::class,
            PenjualanSeeder::class,
            PengeluaranSeeder::class,
        ]);
    }
}