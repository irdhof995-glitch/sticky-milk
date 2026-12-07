<?php

use App\Filament\Resources\Produks\Pages\ListProduks;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

it('previews searched products before opening edit', function () {
    $produk = Produk::create([
        'varian_rasa' => 'Mangga',
        'ukuran_cup' => 'Medium',
        'harga' => 11000,
    ]);

    $this->actingAs(User::factory()->create());

    $component = Livewire::test(ListProduks::class)
        ->searchTable('Mangga')
        ->assertCanSeeTableRecords([$produk])
        ->assertTableActionExists('view', record: $produk)
        ->assertTableActionExists('edit', record: $produk)
        ->mountTableAction('view', $produk)
        ->assertTableActionDataSet([
            'varian_rasa' => 'Mangga',
            'ukuran_cup' => 'Medium',
            'harga' => '11.000',
        ]);

    expect($component->instance()->getTable()->getRecordUrl($produk))->toBeNull();
});
