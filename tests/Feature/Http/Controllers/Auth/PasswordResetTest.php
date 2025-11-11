<?php

declare(strict_types=1);

use App\Actions\Fortify\ConfirmTwoFactor;
use App\Enums\Crm;
use App\User;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Controllers\PasswordController;
use Tests\TenantedTestCase;

use function Pest\Laravel\partialMock;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group('Auth');

beforeEach(function () {
    $this->seed(TermSeeder::class);
});

describe(PasswordController::class, function () {
    it('successfully retrieves user with duplicate email for password reset on introducer portal', function () {
        User::factory()->active()->customer()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $user = User::factory()->active()->introducer()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://portal.introducer.test/reset-password', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk();

        $user->refresh();
        expect(Hash::check($newPassword, $user->password))->toBeTrue();
    });

    it('successfully retrieves user with duplicate email for password reset on customer portal', function () {
        User::factory()->active()->introducer()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $user = User::factory()->active()->customer()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://portal.customer.test/reset-password', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk();

        $user->refresh();
        expect(Hash::check($newPassword, $user->password))->toBeTrue();
    });

    it('successfully retrieves user with duplicate email for password reset on afx', function () {
        User::factory()->active()->customer()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $user = User::factory()->active()->afx()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://asset-finance-exchange.test/reset-password', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk();

        $user->refresh();
        expect(Hash::check($newPassword, $user->password))->toBeTrue();
    });

    it('successfully retrieves user with duplicate email for password reset on nodifi', function () {
        User::factory()->active()->customer()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $user = User::factory()->active()->nodifi()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://nodifi-portal.test/reset-password', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk();

        $user->refresh();
        expect(Hash::check($newPassword, $user->password))->toBeTrue();
    });

    it('will authenticate the user after the password reset', function () {
        $user = User::factory()->active()->nodifi()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://nodifi-portal.test/reset-password', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk();

        $user->refresh();
        expect(Hash::check($newPassword, $user->password))->toBeTrue();
        expect(Auth::check())->toBeTrue();
    });

    it('will redirect the user after the password reset to the 2FA setup where appropriate', function () {
        config(['features.enforce_2fa.enabled' => true]);

        $user = User::factory()->active()->customer()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        });

        app(EnableTwoFactorAuthentication::class)->__invoke($user);

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://portal.customer.test/reset-password', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->two_factor_setup->toBeTrue();
            });

        $user->refresh();
        expect(Hash::check($newPassword, $user->password))->toBeTrue();
        expect(Auth::check())->toBeFalse();
    });

    it('will redirect the user after the password reset to the 2FA confirmation if already setup', function () {
        config(['features.enforce_2fa.enabled' => true]);

        $user = User::factory()->active()->customer()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('generateSecretKey')->andReturn('foo');
            $mock->shouldReceive('verify')->andReturn(true);
        });

        app(EnableTwoFactorAuthentication::class)->__invoke($user);

        app(ConfirmTwoFactor::class)->__invoke($user, 'foo');

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://portal.customer.test/reset-password', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->two_factor->toBeTrue();
            });

        $user->refresh();
        expect(Hash::check($newPassword, $user->password))->toBeTrue();
        expect(Auth::check())->toBeFalse();
    });

    it('will prevent auto auth after a reset if user is a NodifiCRM User', function () {
        config(['features.enforce_2fa.enabled' => true]);

        $user = User::factory()->active()->nodifi()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://nodifi-portal.test/reset-password', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([Fortify::username()]);

        expect(Auth::check())->toBeFalse();
    });

    it('will prevent auto auth after a reset if user is a MyCRM User', function () {
        config(['features.enforce_2fa.enabled' => true]);

        $user = User::factory()->active()->nodifi()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $user->defaultGroup()->update([
            'crm' => Crm::MyCRM->value,
        ]);

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://nodifi-portal.test/reset-password', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([Fortify::username()]);

        expect(Auth::check())->toBeFalse();
    });
});
