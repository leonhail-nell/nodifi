<?php

declare(strict_types=1);

use App\Models\Application\PlatformDomain;
use App\Notifications\TwoFactorCodeNotification;
use App\User;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Notification;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Tests\TenantedTestCase;

use function Pest\Laravel\partialMock;
use function Pest\Laravel\postJson;
use function Pest\Laravel\withSession;

uses(TenantedTestCase::class)->group('Auth');

beforeEach(function () {
    // These requests must be stateful.
    config(['sanctum.stateful' => ['localhost']]);
});

it('successfully resends two factor code for customer portal user', function () {
    $platformDomain = PlatformDomain::factory()->create();

    Context::add('platform-domain', $platformDomain);

    $user = User::factory()->active()->customer()->create([
        'email' => 'customer@test.com',
    ]);

    Notification::fake();

    withSession(['login.id' => $user->id])
        ->postJson(
            route('api.v2.two-factor.resend'),
            headers: ['referer' => 'localhost']
        )
        ->assertNoContent();

    expect($user->refresh()->two_factor_notification_code)->not->toBeNull()
        ->and($user->two_factor_notification_code_expires_at)->not->toBeNull()
        ->and($user->two_factor_notification_code_expires_at->isFuture())->toBeTrue();

    Notification::assertSentTo($user, TwoFactorCodeNotification::class);
});

it('successfully resends two factor code for app-based user', function () {
    $platformDomain = PlatformDomain::factory()->create();

    Context::add('platform-domain', $platformDomain);

    $user = User::factory()->active()->introducer()->create([
        'email' => 'introducer@test.com',
    ]);

    partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
        $mock->shouldReceive('generateSecretKey')->andReturn('test-secret');
    });

    app(EnableTwoFactorAuthentication::class)->__invoke($user);

    withSession(['login.id' => $user->id])
        ->postJson(
            route('api.v2.two-factor.resend'),
            headers: ['referer' => 'localhost']
        )
        ->assertNoContent();

    expect($user->refresh()->two_factor_secret)->not->toBeNull();
});

it('fails when no challenged user in session', function () {
    postJson(
        route('api.v2.two-factor.resend'),
        headers: ['referer' => 'localhost']
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['code']);
});

it('fails when user is not found', function () {
    withSession(['login.id' => 99999])
        ->postJson(
            route('api.v2.two-factor.resend'),
            headers: ['referer' => 'localhost']
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['code']);
});

it('generates new code and expires at time for notification-based 2fa', function () {
    $platformDomain = PlatformDomain::factory()->create();

    Context::add('platform-domain', $platformDomain);

    $user = User::factory()->active()->customer()->create([
        'email' => 'customer@test.com',
        'two_factor_notification_code' => '123456',
        'two_factor_notification_code_expires_at' => now()->subMinutes(10),
    ]);

    $oldCode = $user->two_factor_notification_code;
    $oldExpiresAt = $user->two_factor_notification_code_expires_at;

    Notification::fake();

    withSession(['login.id' => $user->id])
        ->postJson(
            route('api.v2.two-factor.resend'),
            headers: ['referer' => 'localhost']
        )
        ->assertNoContent();

    $user->refresh();

    expect($user->two_factor_notification_code)->not->toBe($oldCode)
        ->and($user->two_factor_notification_code_expires_at)->not->toBe($oldExpiresAt)
        ->and($user->two_factor_notification_code_expires_at->isFuture())->toBeTrue();

    Notification::assertSentTo($user, TwoFactorCodeNotification::class);
});

it('requires platform domain context for notification-based users', function () {
    $user = User::factory()->active()->customer()->create([
        'email' => 'customer@test.com',
    ]);

    Context::flush();

    withSession(['login.id' => $user->id])
        ->postJson(
            route('api.v2.two-factor.resend'),
            headers: ['referer' => 'localhost']
        )
        ->assertServerError();
});
