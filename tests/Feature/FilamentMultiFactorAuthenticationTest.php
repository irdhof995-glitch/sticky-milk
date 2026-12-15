<?php

use App\Models\User;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

it('encrypts authenticator secrets and excludes them from serialized users', function () {
    $user = User::factory()->create();
    $secret = 'JBSWY3DPEHPK3PXP';

    $user->saveAppAuthenticationSecret($secret);

    expect($user->getAppAuthenticationSecret())->toBe($secret)
        ->and(DB::table('users')->where('id', $user->id)->value('app_authentication_secret'))->not->toBe($secret)
        ->and(array_key_exists('app_authentication_secret', $user->toArray()))->toBeFalse();
});

it('requires an authenticator challenge after a valid password', function () {
    $user = User::factory()->create();
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $component = Livewire::test(Login::class)
        ->fillForm([
            'email' => $user->email,
            'password' => 'password',
        ])
        ->call('authenticate');

    expect($component->get('userUndertakingMultiFactorAuthentication'))->not->toBeNull();

    $this->assertGuest();
});
