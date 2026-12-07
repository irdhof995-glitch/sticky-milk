<?php

use App\Support\Rekap;

it('uses the current month when no date filters are provided', function () {
    $this->travelTo(new DateTimeImmutable('2026-12-08 10:15:00'));

    [$dari, $sampai] = Rekap::rentang(null);

    expect($dari->toDateString())->toBe('2026-12-01')
        ->and($sampai->toDateString())->toBe('2026-12-08');
});

it('uses the start of the selected month when only an end date is provided', function () {
    $this->travelTo(new DateTimeImmutable('2026-12-08 10:15:00'));

    [$dari, $sampai] = Rekap::rentang(['sampai' => '2026-11-18']);

    expect($dari->toDateString())->toBe('2026-11-01')
        ->and($sampai->toDateString())->toBe('2026-11-18');
});
