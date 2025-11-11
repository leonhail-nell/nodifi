<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\AccountSetupController;
use App\Models\Application\Commitment;
use App\Models\Application\Term;
use App\User;
use Database\Seeders\Terms\TermSeeder;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\TwoFactorAuthenticationProvider;
use Tests\TenantedTestCase;

use function Pest\Laravel\partialMock;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group('Auth');

beforeEach(function () {
    $this->seed(TermSeeder::class);
});

describe(AccountSetupController::class, function () {
    it('successfully setup account and attach commitment & terms', function () {
        $user = User::factory()->active()->introducer()->create([
            'email' => 'introducer@nodifi.test',
        ]);

        $token = app(PasswordBroker::class)->createToken($user);
        $newPassword = 'Passwordislong!2';

        postJson('http://portal.introducer.test/account-setup', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk()
            ->assertJson([
                'status' => PasswordBroker::PASSWORD_RESET,
            ]);

        $user->refresh();
        expect(Hash::check($newPassword, $user->password))->toBeTrue();

        $commitment = Commitment::where('committer_user_id', $user->id)->first();
        expect($commitment)->not->toBeNull();

        $attachedTerms = $commitment->terms->pluck('slug')->toArray();
        expect($attachedTerms)->toContain('portal-terms-of-use-and-privacy-policy');
    });

    it('returns failed response when password reset token is invalid', function () {
        $user = User::factory()->active()->introducer()->create([
            'email' => 'introducer@nodifi.test',
        ]);

        postJson('http://portal.introducer.test/account-setup', [
            'email' => $user->email,
            'password' => 'newPassword123!',
            'password_confirmation' => 'newPassword123!',
            'token' => 'invalid-token',
            'termsOfUse' => true,
        ])->assertUnprocessable();

        $commitment = Commitment::where('committer_user_id', $user->id)->first();
        expect($commitment)->toBeNull();
    });

    it('returns failed response when password reset token is expired', function () {
        $user = User::factory()->active()->introducer()->create([
            'email' => 'introducer@nodifi.test',
        ]);
        $token = app(PasswordBroker::class)->createToken($user);

        $this->travel(-config('auth.passwords.users.expire') * 60 - 1)->seconds();

        postJson('http://pilot.introducer.test/account-setup', [
            'email' => $user->email,
            'password' => 'newPassword123!',
            'password_confirmation' => 'newPassword123!',
            'token' => $token,
            'termsOfUse' => true,
        ])->assertUnprocessable();

        $commitment = Commitment::where('committer_user_id', $user->id)->first();
        expect($commitment)->toBeNull();
    });

    it('returns failed response when user does not exist', function () {
        postJson('http://portal.introducer.test/account-setup', [
            'email' => 'nonexistent@example.com',
            'password' => 'newPassword123!',
            'password_confirmation' => 'newPassword123!',
            'token' => 'some-token',
            'termsOfUse' => true,
        ])->assertUnprocessable();
    });

    it('handles case when user is not found after successful password reset', function () {
        $user = User::factory()->active()->introducer()->create([
            'email' => 'introducer@nodifi.test',
        ]);
        $token = app(PasswordBroker::class)->createToken($user);

        $originalEmail = $user->email;
        $user->delete();

        postJson('http://portal.introducer.test/account-setup', [
            'email' => $originalEmail,
            'password' => 'newPassword123!',
            'password_confirmation' => 'newPassword123!',
            'token' => $token,
            'termsOfUse' => true,
        ])->assertJsonValidationErrorFor('email');

        $commitment = Commitment::where('committer_user_id', $user->id)->first();
        expect($commitment)->toBeNull();
    });

    it('validates required fields', function () {
        postJson('http://pilot.introducer.test/account-setup', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'email',
                'password',
                'password_confirmation',
                'token',
                'termsOfUse',
            ]);
    });

    it('validates email format', function () {
        postJson('http://pilot.introducer.test/account-setup', [
            'email' => 'invalid-email',
            'password' => 'newPassword123!',
            'password_confirmation' => 'newPassword123!',
            'token' => 'some-token',
            'termsOfUse' => true,
        ])->assertJsonValidationErrorFor('email');
    });

    it('validates terms of use acceptance', function () {
        $user = User::factory()->active()->introducer()->create([
            'email' => 'introducer@nodifi.test',
        ]);
        $token = app(PasswordBroker::class)->createToken($user);

        postJson('http://portal.introducer.test/account-setup', [
            'email' => $user->email,
            'password' => 'newPassword123!',
            'password_confirmation' => 'newPassword123!',
            'token' => $token,
            'termsOfUse' => false,
        ])->assertJsonValidationErrorFor('termsOfUse');
    });

    it('only attaches terms that exist', function () {
        $user = User::factory()->active()->introducer()->create([
            'email' => 'introducer@nodifi.test',
        ]);
        $token = app(PasswordBroker::class)->createToken($user);

        Term::where('slug', 'introducer-portal-privacy')->delete();

        postJson('http://portal.introducer.test/account-setup', [
            'email' => $user->email,
            'password' => 'Passwordislong!2',
            'password_confirmation' => 'Passwordislong!2',
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk()
            ->assertJson([
                'status' => PasswordBroker::PASSWORD_RESET,
            ]);

        $commitment = Commitment::where('committer_user_id', $user->id)->first();
        expect($commitment)->not->toBeNull();

        $attachedTerms = $commitment->terms->pluck('slug')->toArray();
        expect($attachedTerms)->toContain('portal-terms-of-use-and-privacy-policy');
    });

    it('attaches the broker portal terms for Nodifi internal portal user', function () {
        $user = User::factory()->active()->nodifi()->create([
            'email' => 'internal@nodifi.test',
        ]);
        $token = app(PasswordBroker::class)->createToken($user);

        postJson('http://nodifi-portal.test/account-setup', [
            'email' => $user->email,
            'password' => 'Passwordislong!2',
            'password_confirmation' => 'Passwordislong!2',
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk()
            ->assertJson([
                'status' => PasswordBroker::PASSWORD_RESET,
            ]);

        $commitment = Commitment::where('committer_user_id', $user->id)->first();
        expect($commitment)->not->toBeNull();

        $attachedTerms = $commitment->terms->pluck('slug')->toArray();
        expect($attachedTerms)->toContain('portal-terms-of-use-and-privacy-policy');
    });

    it('creates commitment with correct committer user id', function () {
        $user = User::factory()->active()->introducer()->create([
            'email' => 'introducer@nodifi.test',
        ]);
        $token = app(PasswordBroker::class)->createToken($user);

        postJson('http://portal.introducer.test/account-setup', [
            'email' => $user->email,
            'password' => 'Passwordislong!2',
            'password_confirmation' => 'Passwordislong!2',
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk()
            ->assertJson([
                'status' => PasswordBroker::PASSWORD_RESET,
            ]);

        $commitment = Commitment::where('committer_user_id', $user->id)->first();
        expect($commitment)->not->toBeNull();
        expect($commitment->committer_user_id)->toBe($user->id);
    });

    it('does not create multiple commitments for same user', function () {
        $user = User::factory()->active()->introducer()->create([
            'email' => 'introducer@nodifi.test',
        ]);
        $token = app(PasswordBroker::class)->createToken($user);

        postJson('http://portal.introducer.test/account-setup', [
            'email' => $user->email,
            'password' => 'Passwordislong!2',
            'password_confirmation' => 'Passwordislong!2',
            'token' => $token,
            'termsOfUse' => true,
        ])
            ->assertOk()
            ->assertJson([
                'status' => PasswordBroker::PASSWORD_RESET,
            ]);

        $newToken = app(PasswordBroker::class)->createToken($user);

        postJson('http://portal.introducer.test/account-setup', [
            'email' => $user->email,
            'password' => 'Passwordisreallylong!2',
            'password_confirmation' => 'Passwordisreallylong!2',
            'token' => $newToken,
            'termsOfUse' => true,
        ]);

        $commitmentCount = Commitment::where('committer_user_id', $user->id)->count();
        expect($commitmentCount)->toBe(1);
    });

    it('successfully retrieves user with duplicate email for password reset', function () {
        User::factory()->active()->customer()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $user = User::factory()->active()->introducer()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://portal.introducer.test/account-setup', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk();

        $user->refresh();
        expect(Hash::check($newPassword, $user->password))->toBeTrue();

        $commitment = Commitment::where('committer_user_id', $user->id)->first();

        expect($commitment)->not->toBeNull();

        $attachedTerms = $commitment->terms->pluck('slug')->toArray();
        expect($attachedTerms)->toContain('portal-terms-of-use-and-privacy-policy');
    });

    it('authenticates the user after account setup', function () {
        $user = User::factory()->active()->introducer()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://portal.introducer.test/account-setup', [
            'email' => $user->email,
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
            'token' => $token,
            'termsOfUse' => true,
        ])->assertOk();

        expect(Auth::check())->toBeTrue();
    });

    it('redirects the user to 2FA setup after account creation if appropriate', function () {
        config(['features.enforce_2fa.enabled' => true]);

        $user = User::factory()->active()->introducer()->b2b()->create([
            'email' => 'squirtle@nodifi.test',
        ]);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        });

        app(EnableTwoFactorAuthentication::class)->__invoke($user);

        $token = app(PasswordBroker::class)->createToken($user);

        $newPassword = 'Passwordislong!2';

        postJson('http://portal.introducer.test/account-setup', [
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

        expect(Auth::check())->toBeFalse();
    });
});
