<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\Fortify\ConfirmTwoFactor;
use App\Enums\Crm;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Passport\Client;
use App\Observers\TokenObserver;
use App\User;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Passport\ClientRepository;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

use function Pest\Laravel\partialMock;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe('Passport two factor authentication', function () {
    beforeEach(function () {
        config(['features.enforce_2fa.enabled' => true]);
    });

    it('does not require 2fa for non-b2b users', function () {
        $user = User::factory()->b2c()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        requestToken()
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'refresh_token',
            ]);
    });

    it('does not require 2fa for oauth clients that are not "nodifi-cloud"', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        requestToken(createClient(name: 'not-nodifi-cloud'))
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'refresh_token',
            ]);
    });

    it('does not require 2fa for personal access tokens', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        expect($user->createToken('test-token')->accessToken)->not->toBeNull();
    });

    it('does not require 2fa for refresh tokens', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);
        $client = createClient();

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(true);
        });

        $refreshToken = requestToken(client: $client, code: 'foo')
            ->assertOk()
            ->json('refresh_token');

        requestRefreshedToken($refreshToken, $client)
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'refresh_token',
            ]);
    });

    it('forces MyCRM users to log in with MyCRM.', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        $user->defaultGroup()->associate(Group::factory()->create([
            'crm' => Crm::MyCRM,
        ]))->save();

        requestToken()
            ->assertUnprocessable()
            ->assertJsonPath('message', __('auth.mycrm_login_required'))
            ->assertValidationFields(TokenObserver::TWO_FACTOR_USER_ERROR_FIELD);
    });

    it('forces AFX users to log in with AFX.', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        $user->defaultGroup()->associate(Group::factory()->create([
            'crm' => null,
            'platform' => Platform::Afx,
        ]))->save();

        requestToken()
            ->assertUnprocessable()
            ->assertJsonPath('message', __('auth.afx_login_required'))
            ->assertValidationFields(TokenObserver::TWO_FACTOR_USER_ERROR_FIELD);
    });

    it('does not force MyCRM users to log in with MyCRM if the feature is not enabled.', function () {
        config(['features.enforce_2fa.enabled' => false]);

        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        $user->defaultGroup()->associate(Group::factory()->create([
            'crm' => Crm::MyCRM,
        ]))->save();

        requestToken()
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'refresh_token',
            ]);
    });

    it('requires b2b nodifi-cloud users to set up 2fa', function () {
        User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        requestToken()
            ->assertForbidden()
            ->assertJsonPath('message', __('auth.two_factor_setup_required'))
            ->assertJsonStructure([
                'message',
                'svg',
                'url',
                'recovery_codes',
            ]);
    });

    it('requires b2b nodifi-cloud users to confirm 2fa', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function (MockInterface $mock) {
            $mock->shouldReceive('qrCodeUrl')->andReturn('Mr. QR Code');
        });

        requestToken()
            ->assertForbidden()
            ->assertJsonPath('message', __('auth.two_factor_setup_required'))
            ->assertJsonStructure([
                'message',
                'svg',
                'url',
                'recovery_codes',
            ]);
    });

    it('does not override current 2fa when enabling 2fa', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function (MockInterface $mock) {
            $mock->shouldReceive('qrCodeUrl')->andReturn('Mr. QR Code');
            $mock->shouldNotReceive('generateSecretKey');
        });

        requestToken()
            ->assertForbidden()
            ->assertJsonPath('message', __('auth.two_factor_setup_required'))
            ->assertJsonStructure([
                'message',
                'svg',
                'url',
                'recovery_codes',
            ]);
    });

    it('requires b2b nodifi-cloud users to provide a code', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        requestToken()
            ->assertUnprocessable()
            ->assertJsonPath('message', __('auth.two_factor_code_required'))
            ->assertValidationFields(TokenObserver::TWO_FACTOR_ERROR_FIELD);
    });

    it('requires a valid 2fa code', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(false);
        });

        requestToken(code: 'foo')
            ->assertUnprocessable()
            ->assertJsonPath('message', __('auth.two_factor_code_invalid'))
            ->assertValidationFields(TokenObserver::TWO_FACTOR_ERROR_FIELD);
    });

    it('allows b2b users to authenticate using 2fa', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(true);
        });

        requestToken(code: 'foo')
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'refresh_token',
            ]);
    });

    it('allows non-b2b users to configure 2fa', function () {
        $user = User::factory()->b2c()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(false);
        });

        requestToken(code: 'foo')
            ->assertUnprocessable()
            ->assertJsonPath('message', __('auth.two_factor_code_invalid'))
            ->assertValidationFields(TokenObserver::TWO_FACTOR_ERROR_FIELD);
    });

    it('allows non-b2b users to authenticate using 2fa', function () {
        $user = User::factory()->b2c()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(true);
        });

        requestToken(code: 'foo')
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'refresh_token',
            ]);
    });

    it('allows users not on the "nodifi-cloud" oauth client to configure 2fa', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(false);
        });

        requestToken(code: 'foo', client: createClient('not-nodifi-cloud'))
            ->assertUnprocessable()
            ->assertJsonPath('message', __('auth.two_factor_code_invalid'))
            ->assertValidationFields(TokenObserver::TWO_FACTOR_ERROR_FIELD);
    });

    it('allows users not on the "nodifi-cloud" oauth client to authenticate using 2fa', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(true);
        });

        requestToken(code: 'foo', client: createClient('not-nodifi-cloud'))
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'refresh_token',
            ]);
    });

    it('does not enforce 2fa if the feature is not enabled', function () {
        config(['features.enforce_2fa.enabled' => false]);

        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);

        requestToken()
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'refresh_token',
            ]);
    });

    it('still works when the feature is not enforced', function () {
        config(['features.enforce_2fa.enabled' => false]);

        $user = User::factory()->b2c()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(true);
        });

        requestToken(code: 'foo')
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'refresh_token',
            ]);
    });

    it('still blocks access when the feature is not enforced', function () {
        config(['features.enforce_2fa.enabled' => false]);

        $user = User::factory()->b2c()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);
        confirm2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(false);
        });

        requestToken(code: 'foo')
            ->assertUnprocessable()
            ->assertJsonPath('message', __('auth.two_factor_code_invalid'))
            ->assertValidationFields(TokenObserver::TWO_FACTOR_ERROR_FIELD);
    });

    it('allows a user to confirm a 2fa code after scanning their qr code', function () {
        $user = User::factory()->b2b()->create([
            'username' => 'testing.2fa',
            'active' => true,
            'password' => Hash::make('secret'),
        ]);

        enable2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(true);
        });

        requestToken(code: 'foo')
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'refresh_token',
            ]);

        expect($user->refresh()->isTwoFactorConfirmed())->toBeTrue();
    });

    it('can request a client credentials token for the nodifi-cloud client', function () {
        User::factory()->withDefaultGroup([
            'platform' => Platform::Afx->value,
            'crm' => null,
        ])
            ->b2b()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        requestClientCredentials()
            ->assertOk();
    });

    it('rejects an afx user from non-afx domains when requesting a access token', function () {
        User::factory()->withDefaultGroup([
            'platform' => Platform::Afx->value,
            'crm' => null,
        ])
            ->b2b()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        requestToken()
            ->assertUnprocessable()
            ->assertValidationFields(TokenObserver::TWO_FACTOR_USER_ERROR_FIELD);
    });

    it('rejects an afx user from non-afx domains when requesting a refresh token', function () {
        $user = User::factory()->withDefaultGroup([
            'platform' => Platform::Nodifi->value,
            'crm' => null,
        ])
            ->b2b()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        enable2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(true);
        });

        $client = createClient();
        $refreshToken = requestToken(client: $client, code: 'foo')
            ->assertOk()
            ->json('refresh_token');

        $user->defaultGroup()->update([
            'platform' => Platform::Afx->value,
        ]);
        requestRefreshedToken($refreshToken, $client)
            ->assertUnprocessable()
            ->assertValidationFields(TokenObserver::TWO_FACTOR_USER_ERROR_FIELD);
    });

    it('rejects a mycrm user from non-mycrm domains when requesting a access token', function () {
        User::factory()->withDefaultGroup([
            'platform' => Platform::Nodifi->value,
            'crm' => Crm::MyCRM->value,
        ])
            ->b2b()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        requestToken()
            ->assertUnprocessable()
            ->assertValidationFields(TokenObserver::TWO_FACTOR_USER_ERROR_FIELD);
    });

    it('allows a mycrm user from non-mycrm domains when requesting a refresh token', function () {
        $user = User::factory()->withDefaultGroup([
            'platform' => Platform::Nodifi->value,
            'crm' => null,
        ])
            ->b2b()
            ->create([
                'username' => 'testing.2fa',
                'active' => true,
                'password' => Hash::make('secret'),
            ]);

        enable2fa($user);

        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(true);
        });

        $client = createClient();
        $refreshToken = requestToken(client: $client, code: 'foo')
            ->assertOk()
            ->json('refresh_token');

        $user->defaultGroup()->update([
            'crm' => Crm::MyCRM->value,
        ]);

        requestRefreshedToken($refreshToken, $client)
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'refresh_token',
            ]);
    });

    function createClient(string $name = 'nodifi-cloud'): Client
    {
        return App::make(ClientRepository::class)->createPasswordGrantClient($name);
    }

    function enable2fa(User $user): void
    {
        partialMock(TwoFactorAuthenticationProvider::class, function (MockInterface $mock) {
            $mock->shouldReceive('generateSecretKey')->andReturn('foo');
        });

        app(EnableTwoFactorAuthentication::class)->__invoke($user);
    }

    function confirm2fa(User $user): void
    {
        partialMock(TwoFactorAuthenticationProvider::class, function ($mock) {
            $mock->shouldReceive('verify')->andReturn(true);
        });

        app(ConfirmTwoFactor::class)->__invoke($user, 'foo');
    }

    function request2faSetupToken($username = 'testing.2fa', $password = 'secret'): TestResponse
    {
        $client = createClient();

        return postJson(route('passport.token'), [
            'client_id' => $client->id,
            'client_secret' => $client->secret,
            'username' => $username,
            'password' => $password,
            'grant_type' => 'password',
            'scope' => 'two-factor.setup',
        ]);
    }

    function requestToken(?Client $client = null, $username = 'testing.2fa', $password = 'secret', $code = ''): TestResponse
    {
        $client ??= createClient();

        return postJson(route('passport.token'), [
            'client_id' => $client->id,
            'client_secret' => $client->secret,
            'username' => $username,
            'password' => $password,
            'grant_type' => 'password',
            ...($code ? ['code' => $code] : []),
        ]);
    }

    function requestRefreshedToken(string $token, ?Client $client = null): TestResponse
    {
        $client ??= createClient();

        return postJson(route('passport.token'), [
            'client_id' => $client->id,
            'client_secret' => $client->secret,
            'refresh_token' => $token,
            'grant_type' => 'refresh_token',
        ]);
    }

    function requestClientCredentials(?Client $client = null): TestResponse
    {
        $client ??= App::make(ClientRepository::class)->createClientCredentialsGrantClient('nodifi-cloud');

        return postJson(route('passport.token'), [
            'client_id' => $client->id,
            'client_secret' => $client->plainSecret,
            'grant_type' => 'client_credentials',
        ]);
    }
});
