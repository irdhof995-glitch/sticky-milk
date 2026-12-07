<?php

use App\Filament\Resources\Pengeluarans\Pages\ListPengeluarans;
use App\Models\Pengeluaran;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

it('previews searched expenses before opening edit', function () {
    $pengeluaran = Pengeluaran::create([
        'nama_biaya' => 'Es batu',
        'nominal' => 12000,
        'tanggal' => '2026-12-08',
    ]);

    $this->actingAs(User::factory()->create());

    $component = Livewire::test(ListPengeluarans::class)
        ->searchTable('Es batu')
        ->assertCanSeeTableRecords([$pengeluaran])
        ->assertTableActionExists('view', record: $pengeluaran)
        ->assertTableActionExists('edit', record: $pengeluaran)
        ->mountTableAction('view', $pengeluaran)
        ->assertTableActionDataSet([
            'tanggal' => '2026-12-08',
            'nama_biaya' => 'Es batu',
            'nominal' => '12.000',
        ]);

    expect($component->instance()->getTable()->getRecordUrl($pengeluaran))->toBeNull();
});
