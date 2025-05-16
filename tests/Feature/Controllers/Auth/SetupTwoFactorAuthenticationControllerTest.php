<?php

declare(strict_types=1);

use App\Actions\Fortify\Data\Responses\SetupTwoFactorAuthenticationData;
use App\User;
use Inertia\Testing\AssertableInertia;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

use function Pest\Laravel\followingRedirects;
use function Pest\Laravel\get;
use function Pest\Laravel\partialMock;

uses(TenantedTestCase::class);

it('redirects to login if user has already confirmed two factor codes', function () {
    $user = User::factory()->create([
        'two_factor_confirmed' => true,
        'two_factor_secret' => 'secret',
    ]);

    session(['login.id' => $user->getKey()]);

    get(route('two-factor.setup'))
        ->assertRedirectToRoute('login');
});

it('returns empty array if user has already confirmed two factor codes and requests application json', function () {
    $user = User::factory()->create([
        'two_factor_confirmed' => true,
        'two_factor_secret' => 'secret',
    ]);

    session(['login.id' => $user->getKey()]);

    get(route('two-factor.setup'), [
        'Accept' => 'application/json',
    ])
        ->assertExactJson([]);
});

it('renders the two factor setup inertia page', function () {
    $user = User::factory()->create([
        'two_factor_confirmed' => false,
        'two_factor_secret' => encrypt('secret'),
        'two_factor_recovery_codes' => encrypt('foo'),
    ]);

    session(['login.id' => $user->getKey()]);

    partialMock(TwoFactorAuthenticationProvider::class, function (MockInterface $mock) {
        $mock->shouldReceive('qrCodeUrl')->andReturn('Mr. QR Code');
    });

    get(route('two-factor.setup'))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Auth/TwoFactorSetup')
            ->has('qrCode')
            ->has('recoveryCodes')
        );
});

it('returns the correct structure for successful request', function () {
    $user = User::factory()->create([
        'two_factor_confirmed' => false,
        'two_factor_secret' => encrypt('secret'),
        'two_factor_recovery_codes' => encrypt('foo'),
    ]);

    session(['login.id' => $user->getKey()]);

    partialMock(TwoFactorAuthenticationProvider::class, function (MockInterface $mock) {
        $mock->shouldReceive('qrCodeUrl')->andReturn('Mr. QR Code');
    });

    get(route('two-factor.setup'), [
        'Accept' => 'application/json',
    ])
        ->assertJsonStructure(SetupTwoFactorAuthenticationData::structure());
});

it('handles no user in session', function () {
    followingRedirects();

    get(route('two-factor.setup'))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Auth/LoginPage')
        );
});
