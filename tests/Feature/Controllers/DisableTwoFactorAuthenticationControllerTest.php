<?php

declare(strict_types=1);

use App\Actions\Fortify\ConfirmTwoFactor;
use Illuminate\Http\Response;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Passport::actingAs($this->user = $this->resolveActor('user'));

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        $mock->shouldReceive('verify')->andReturn(true);
    });

    app(EnableTwoFactorAuthentication::class)->__invoke($this->user);
    app(ConfirmTwoFactor::class)->__invoke($this->user, 'foo');
});

it('allows a user to disable 2FA', function () {
    deleteJson(route('api.v1.2fa.disable'))
        ->assertOk();

    expect($this->user->two_factor_confirmed)->toBeFalse();
});

it('requires user to enter the password before 2fa disable', function () {
    deleteJson(route('api.v2.users.two-factor.disable'))
        ->assertStatus(Response::HTTP_LOCKED)
        ->assertJsonPath('message', 'Password confirmation required.');

    expect($this->user->two_factor_confirmed)->toBeTrue();
});

it('will not allow invalid password', function () {
    deleteJson(route('api.v2.users.two-factor.disable'), [
        'password' => 'invalid_password',
    ])
        ->assertUnprocessable()
        ->assertJsonPath('message', 'The provided password is incorrect.');

    expect($this->user->two_factor_confirmed)->toBeTrue();
});

it('will not allow an empty password', function () {
    deleteJson(route('api.v2.users.two-factor.disable'), ['password' => ''])
        ->assertStatus(Response::HTTP_LOCKED)
        ->assertJsonPath('message', 'Password confirmation required.');

    expect($this->user->two_factor_confirmed)->toBeTrue();
});

it('successfully disabled users 2fa', function () {
    deleteJson(route('api.v2.users.two-factor.disable'), ['password' => 'secret'])
        ->assertOk();

    expect($this->user->two_factor_confirmed)->toBeFalse();
});
