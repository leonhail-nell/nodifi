<?php

declare(strict_types=1);

use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('confirms the user can use 2FA', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $this->partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        $mock->shouldReceive('verify')->andReturn(true);
    });

    app(EnableTwoFactorAuthentication::class)->__invoke($user);

    postJson(route('api.v1.2fa.confirm', [
        'code' => 'I will pass',
    ]))
        ->assertOk();

    expect($user->two_factor_confirmed)->toBeTrue();
});
