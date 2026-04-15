<?php

declare(strict_types=1);

use App\Actions\Fortify\ConfirmTwoFactor;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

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

it('requires user to enter the password before 2fa reset', function () {
    postJson(route('api.v2.users.two-factor.reset'))
        ->assertStatus(Response::HTTP_LOCKED)
        ->assertJsonPath('message', 'Password confirmation required.');

    expect($this->user->two_factor_confirmed)->toBeTrue();
});

it('will not allow invalid password', function () {
    postJson(route('api.v2.users.two-factor.reset'), [
        'password' => 'invalid_password',
    ])
        ->assertUnprocessable()
        ->assertJsonPath('message', 'The provided password is incorrect.');

    expect($this->user->two_factor_confirmed)->toBeTrue();
});

it('will not allow an empty password', function () {
    postJson(route('api.v2.users.two-factor.reset'), [
        'password' => '',
    ])
        ->assertStatus(Response::HTTP_LOCKED)
        ->assertJsonPath('message', 'Password confirmation required.');

    expect($this->user->two_factor_confirmed)->toBeTrue();
});

it('successfully reset users 2fa', function () {
    $sessionMock = Mockery::mock();
    $sessionMock->shouldReceive('put')
        ->once()
        ->with([
            'login.id' => $this->user->getKey(),
            'login.remember' => true,
        ]);

    $this->mock(Request::class, function ($mock) use ($sessionMock) {
        $mock->shouldReceive('session')->andReturn($sessionMock);
        $mock->shouldReceive('authenticatedUser')->andReturn($this->user);
        $mock->shouldReceive('boolean')->with('remember')->andReturn(true);
    });

    postJson(route('api.v2.users.two-factor.reset'), [
        'password' => 'secret',
        'remember' => true,
    ])
        ->assertOk();

    expect($this->user->two_factor_confirmed)->toBeFalse();
    expect($this->user->two_factor_secret)->toBeString();
    expect($this->user->two_factor_recovery_codes)->toBeString();
});
