<?php

declare(strict_types=1);

use App\User;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

use function Pest\Laravel\from;
use function Pest\Laravel\partialMock;
use function Pest\Laravel\post;

uses(TenantedTestCase::class);

it('logs in a user with a valid code', function () {
    $user = User::factory()->create([
        'two_factor_confirmed' => false,
        'two_factor_secret' => encrypt('secret'),
        'two_factor_recovery_codes' => encrypt('foo'),
    ]);

    session(['login.id' => $user->getKey()]);

    partialMock(TwoFactorAuthenticationProvider::class, function (MockInterface $mock) {
        $mock->shouldReceive('verify')->andReturn(true);
    });

    post(route('two-factor.confirm-setup'), [
        'code' => 'foo',
    ])
        ->assertRedirect(route('inertia.index'));
});

it('logs in a user with a valid code - returns 204 when requesting json', function () {
    $user = User::factory()->create([
        'two_factor_confirmed' => false,
        'two_factor_secret' => encrypt('secret'),
        'two_factor_recovery_codes' => encrypt('foo'),
    ]);

    session(['login.id' => $user->getKey()]);

    partialMock(TwoFactorAuthenticationProvider::class, function (MockInterface $mock) {
        $mock->shouldReceive('verify')->andReturn(true);
    });

    post(route('two-factor.confirm-setup'), [
        'code' => 'foo',
    ], [
        'Accept' => 'application/json',
    ])
        ->assertNoContent();
});

it('rejects a user with an invalid code', function () {
    $user = User::factory()->create([
        'two_factor_confirmed' => false,
        'two_factor_secret' => encrypt('secret'),
        'two_factor_recovery_codes' => encrypt('foo'),
    ]);

    session(['login.id' => $user->getKey()]);

    partialMock(TwoFactorAuthenticationProvider::class, function (MockInterface $mock) {
        $mock->shouldReceive('verify')->andReturn(false);
    });

    from(route('two-factor.setup'));

    post(route('two-factor.confirm-setup'), [
        'code' => 'foo',
    ])
        ->assertSessionHasErrors('code')
        ->assertRedirect(route('two-factor.setup'));
});
