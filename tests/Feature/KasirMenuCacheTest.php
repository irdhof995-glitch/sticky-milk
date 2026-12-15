<?php

use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

uses(LazilyRefreshDatabase::class);

it('refreshes the menu after products are saved or deleted', function () {
    $this->actingAs(User::factory()->create());

    $produk = Produk::create([
        'varian_rasa' => 'Matcha',
        'ukuran_cup' => 'Medium',
        'harga' => 11000,
    ]);

    $this->get(route('kasir'))
        ->assertOk()
        ->assertViewHas('menu', fn (Collection $menu): bool => $menu->first()['ukuran'][0]['harga'] === 11000);

    $produk->update(['harga' => 12000]);
    Produk::create([
        'varian_rasa' => 'Taro',
        'ukuran_cup' => 'Small',
        'harga' => 8000,
    ]);

    $this->get(route('kasir'))
        ->assertOk()
        ->assertViewHas('menu', function (Collection $menu): bool {
            return $menu->firstWhere('nama', 'Matcha')['ukuran'][0]['harga'] === 12000
                && $menu->firstWhere('nama', 'Taro')['ukuran'][0]['harga'] === 8000;
        });

    $produk->delete();

    $this->get(route('kasir'))
        ->assertOk()
        ->assertViewHas('menu', fn (Collection $menu): bool => $menu->firstWhere('nama', 'Matcha') === null);
});

it('expires cached menu data after 30 minutes', function () {
    $this->actingAs(User::factory()->create());

    $produk = Produk::create([
        'varian_rasa' => 'Original',
        'ukuran_cup' => 'Small',
        'harga' => 8000,
    ]);

    $this->get(route('kasir'))
        ->assertOk()
        ->assertViewHas('menu', fn (Collection $menu): bool => $menu->first()['ukuran'][0]['harga'] === 8000);

    DB::table('produk')->where('id', $produk->id)->update(['harga' => 9000]);

    $this->travel(29)->minutes();

    $this->get(route('kasir'))
        ->assertOk()
        ->assertViewHas('menu', fn (Collection $menu): bool => $menu->first()['ukuran'][0]['harga'] === 8000);

    $this->travel(2)->minutes();

    $this->get(route('kasir'))
        ->assertOk()
        ->assertViewHas('menu', fn (Collection $menu): bool => $menu->first()['ukuran'][0]['harga'] === 9000);
});
