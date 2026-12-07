<?php

use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

uses(LazilyRefreshDatabase::class);

it('shows stored product images in the cashier menu and allows products without images', function () {
    Storage::fake('public');

    $imagePath = 'produk/matcha.webp';
    Storage::disk('public')->put($imagePath, 'test image content');

    $produkDenganGambar = Produk::create([
        'varian_rasa' => 'Matcha',
        'ukuran_cup' => 'Medium',
        'harga' => 11000,
        'gambar' => $imagePath,
    ]);

    $produkTanpaGambar = Produk::create([
        'varian_rasa' => 'Original',
        'ukuran_cup' => 'Small',
        'harga' => 8000,
    ]);

    $response = $this->actingAs(User::factory()->create())
        ->get(route('kasir'));

    $response->assertOk()
        ->assertViewHas('menu', function (Collection $menu) use ($imagePath): bool {
            $matcha = $menu->firstWhere('nama', 'Matcha');
            $original = $menu->firstWhere('nama', 'Original');

            return $matcha['ukuran'][0]['gambar'] === '/storage/'.$imagePath
                && $original['ukuran'][0]['gambar'] === null;
        })
        ->assertSee(':src="produk.gambar"', false);

    $this->assertDatabaseHas('produk', [
        'id' => $produkDenganGambar->id,
        'gambar' => $imagePath,
    ]);

    $this->assertDatabaseHas('produk', [
        'id' => $produkTanpaGambar->id,
        'gambar' => null,
    ]);
});
