<?php

declare(strict_types=1);

use App\Actions\Fortify\ConfirmTwoFactor;
use App\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    config(['features.enforce_2fa.enabled' => false]);
});

it('authenticates a user that does not have 2FA set up', function () {
    $user = User::factory()->create([
        'username' => 'testing.2fa',
        'active' => true,
        'password' => Hash::make('secret'),
    ]);

    $client = $this->createClient($user);

    postJson(route('passport.token'), [
        'client_id' => $client->id,
        'client_secret' => $client->plainSecret,
        'username' => 'testing.2fa',
        'password' => 'secret',
        'grant_type' => 'password',
    ])
        ->assertOk()
        ->assertJsonStructure([
            'access_token',
            'refresh_token',
        ]);
});

it('authenticates a user that does not have 2FA confimed', function () {
    $user = User::factory()->create([
        'username' => 'testing.2fa',
        'active' => true,
        'password' => Hash::make('secret'),
    ]);

    app(EnableTwoFactorAuthentication::class)->__invoke($user);

    $client = $this->createClient($user);

    postJson(route('passport.token'), [
        'client_id' => $client->id,
        'client_secret' => $client->plainSecret,
        'username' => 'testing.2fa',
        'password' => 'secret',
        'grant_type' => 'password',
    ])
        ->assertOk();
});

it('allows personal access tokens without 2fa', function () {
    $user = User::factory()->create([
        'username' => 'testing.2fa',
        'active' => true,
        'password' => Hash::make('secret'),
    ]);

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        $mock->shouldReceive('verify')->andReturn(true);
    });

    app(EnableTwoFactorAuthentication::class)->__invoke($user);
    app(ConfirmTwoFactor::class)->__invoke($user, 'foo');

    expect($user->createToken('test-token')->accessToken)->not->toBeNull();
});

it('requests a 2FA code if 2FA is set up and no code is provided', function () {
    $user = User::factory()->create([
        'username' => 'testing.2fa',
        'active' => true,
        'password' => Hash::make('secret'),
    ]);

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        $mock->shouldReceive('verify')->andReturn(true);
    });

    app(EnableTwoFactorAuthentication::class)->__invoke($user);
    app(ConfirmTwoFactor::class)->__invoke($user, 'foo');

    $client = $this->createClient($user);

    postJson(route('passport.token'), [
        'client_id' => $client->id,
        'client_secret' => $client->plainSecret,
        'username' => 'testing.2fa',
        'password' => 'secret',
        'grant_type' => 'password',
    ])
        ->assertUnprocessable()
        ->assertValidationFields('code');
});

it('fails if 2FA is set up and an invalid code is provided', function () {
    $user = User::factory()->create([
        'username' => 'testing.2fa',
        'active' => true,
        'password' => Hash::make('secret'),
    ]);

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        $mock->shouldReceive('verify')->andReturn(true);
    });

    app(EnableTwoFactorAuthentication::class)->__invoke($user);
    app(ConfirmTwoFactor::class)->__invoke($user, 'foo');

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('verify')->andReturn(false);
    });

    $client = $this->createClient($user);

    postJson(route('passport.token'), [
        'client_id' => $client->id,
        'client_secret' => $client->plainSecret,
        'username' => 'testing.2fa',
        'password' => 'secret',
        'code' => 'I will fail',
        'grant_type' => 'password',
    ])
        ->assertUnprocessable()
        ->assertValidationFields('code');
});

it('verifies 2FA code and returns a token', function () {
    $user = User::factory()->create([
        'username' => 'testing.2fa',
        'active' => true,
        'password' => Hash::make('secret'),
    ]);

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        $mock->shouldReceive('verify')->andReturn(true);
    });

    app(EnableTwoFactorAuthentication::class)->__invoke($user);
    app(ConfirmTwoFactor::class)->__invoke($user, 'foo');

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('verify')->andReturn(true);
    });

    $client = $this->createClient($user);

    postJson(route('passport.token'), [
        'client_id' => $client->id,
        'client_secret' => $client->plainSecret,
        'username' => 'testing.2fa',
        'password' => 'secret',
        'code' => 'I will pass',
        'grant_type' => 'password',
    ])
        ->assertOk()
        ->assertJsonStructure([
            'access_token',
            'refresh_token',
        ]);
});

it('does not require a two factor code when refreshing a token', function () {
    $user = User::factory()->create([
        'username' => 'testing.2fa',
        'active' => true,
        'password' => Hash::make('secret'),
    ]);

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        $mock->shouldReceive('verify')->andReturn(true);
    });

    app(EnableTwoFactorAuthentication::class)->__invoke($user);
    app(ConfirmTwoFactor::class)->__invoke($user, 'foo');

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('verify')->andReturn(true);
    });

    $client = $this->createClient($user);

    $refreshToken = postJson(route('passport.token'), [
        'client_id' => $client->id,
        'client_secret' => $client->plainSecret,
        'username' => 'testing.2fa',
        'password' => 'secret',
        'code' => 'I will pass',
        'grant_type' => 'password',
    ])->json('refresh_token');

    postJson(route('passport.token'), [
        'client_id' => $client->id,
        'client_secret' => $client->plainSecret,
        'refresh_token' => $refreshToken,
        'grant_type' => 'refresh_token',
    ])
        ->assertOk()
        ->assertJsonStructure([
            'access_token',
            'refresh_token',
        ]);
});
