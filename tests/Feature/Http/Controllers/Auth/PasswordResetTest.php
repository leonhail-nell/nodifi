<?php

declare(strict_types=1);

use App\User;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Http\Controllers\PasswordController;
use Tests\TenantedTestCase;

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
});
