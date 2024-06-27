<?php

declare(strict_types=1);

use App\Actions\Fortify\ConfirmTwoFactor;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

it('allows a user to disable 2FA', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        $mock->shouldReceive('verify')->andReturn(true);
    });

    app(EnableTwoFactorAuthentication::class)->__invoke($user);
    app(ConfirmTwoFactor::class)->__invoke($user, 'foo');

    deleteJson(route('api.v1.2fa.disable'))
        ->assertOk();

    expect($user->two_factor_confirmed)->toBeFalse();
});
