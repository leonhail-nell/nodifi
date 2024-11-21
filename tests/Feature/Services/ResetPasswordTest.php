<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Password;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

const PASSWORD = 'ze9hie0Cuw6eiw5i*';

test('an applicant can reset their password', function () {
    /** @var \Illuminate\Auth\Passwords\TokenRepositoryInterface $repository */
    $repository = Password::broker()->getRepository();

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->consumerIndividual()->create();

    /** @var \App\User $user */
    $user = $application->users()->save(
        User::factory()->active()->create()
    );

    // Create the token and ensure the reset token exists for the user
    $token = tap(
        $repository->create($user),
        fn ($token) => expect($repository->exists($user, $token))->toBeTrue()
    );

    $this
        ->postJson('api/v1/password/reset', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'token' => $token,
                    'password' => PASSWORD,
                    'password-confirmation' => PASSWORD,
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertOk();

    // Ensure that the reset token is removed on successful reset
    expect($repository->exists($user, $token))->toBeFalse();
});

test('an applicant must provide their password', function () {
    /** @var \App\User $user */
    $user = User::factory()->active()->create();

    $this
        ->postJson('api/v1/password/reset', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'token' => 'some-token',
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertUnprocessable();

    // Ensure that the reset token is removed on successful reset
    $this->assertDatabaseMissing('password_resets', [
        'email' => $user->email,
    ]);
});

test('an applicant must confirm their password', function () {
    /** @var \Illuminate\Auth\Passwords\TokenRepositoryInterface $repository */
    $repository = Password::broker()->getRepository();

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->consumerIndividual()->create();

    /** @var \App\User $user */
    $user = $application->users()->save(
        User::factory()->active()->create()
    );

    // Create the token and ensure the reset token exists for the user
    $token = tap(
        $repository->create($user),
        fn ($token) => expect($repository->exists($user, $token))->toBeTrue()
    );

    $this
        ->postJson('api/v1/password/reset', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'token' => $token,
                    'password' => PASSWORD,
                    'password-confirmation' => 'not-secret',
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertUnprocessable();

    // Ensure that the reset token is removed on successful reset
    expect($repository->exists($user, $token))->toBeTrue();
});

it('requires a valid password reset token', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->consumerIndividual()->create();

    /** @var \App\User $user */
    $user = $application->users()->save(
        User::factory()->active()->create()
    );

    Password::broker()->getRepository()->create($user);

    $this
        ->postJson('api/v1/password/reset', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'token' => 'not-the-actual-token',
                    'password' => PASSWORD,
                    'password-confirmation' => PASSWORD,
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertBadRequest();

    expect($user->fresh()->password)->toBe($user->password);
});

it('requires a password reset token', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->consumerIndividual()->create();

    /** @var \App\User $user */
    $user = $application->users()->save(
        User::factory()->active()->create()
    );

    Password::broker()->getRepository()->create($user);

    $this
        ->postJson('api/v1/password/reset', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'password' => PASSWORD,
                    'password-confirmation' => PASSWORD,
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertUnprocessable();

    expect($user->fresh()->password)->toBe($user->password);
});

it('requires a non empty password reset token', function (?string $token) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->consumerIndividual()->create();

    /** @var \App\User $user */
    $user = $application->users()->save(
        User::factory()->active()->create()
    );

    Password::broker()->getRepository()->create($user);

    $this
        ->postJson('api/v1/password/reset', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'token' => $token,
                    'password' => PASSWORD,
                    'password-confirmation' => PASSWORD,
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertUnprocessable();

    expect($user->fresh()->password)->toBe($user->password);
})->with('resetTokenProvider');

dataset('resetTokenProvider', function () {
    yield 'Empty string' => [''];

    yield 'Null' => [null];

    yield 'Just a space' => [' '];

    yield 'Multiple spaces' => ['    '];
});

it('requires an active password reset token', function () {
    // Increase token expiration, as these are generated using PHP's native
    // DateTimeInterval values, so aren't affected by Date::setTestNow().
    // This prevents tokens from expiring while we travel through time.
    Passport::tokensExpireIn(Date::now()->addDays(7));

    Carbon::setTestNow(Date::now()->startOfSecond());

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->consumerIndividual()->create();

    /** @var \App\User $user */
    $user = $application->users()->save(
        User::factory()->active()->create()
    );

    $token = Password::broker()->getRepository()->create($user);

    // Advance the clock beyond the password reset token expiry...
    Carbon::setTestNow(Date::now()->addSeconds((config('auth.passwords.users.expire') * 60) + 1));

    $test = function ($status) use ($user, $token) {
        $this
            ->postJson('api/v1/password/reset', [
                'data' => [
                    'attributes' => [
                        'email' => $user->email,
                        'token' => $token,
                        'password' => PASSWORD,
                        'password-confirmation' => PASSWORD,
                    ],
                ],
            ], $this->authenticateAsGuest())
            ->assertStatus($status);
    };

    // ...such that attempting the password reset fails
    $test(400);

    // Then, wind the clock back to the last moment when the token is valid...
    Carbon::setTestNow(Date::now()->subSecond());

    // ...such that attempting the password reset passes
    $test(200);
});

it('requires an active user to reset password', function () {
    /** @var \App\User $user */
    $user = User::factory()->inactive()->create();

    $this
        ->postJson('api/v1/password/reset', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'token' => 'irrelevant',
                    'password' => PASSWORD,
                    'password-confirmation' => PASSWORD,
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertBadRequest();

    // Ensure that the reset token is removed on successful reset
    $this->assertDatabaseMissing('password_resets', [
        'email' => $user->email,
    ]);
});

it('requires a user that exists', function () {
    $this
        ->postJson('api/v1/password/reset', [
            'data' => [
                'attributes' => [
                    'email' => 'notevenhere@domain.com',
                    'token' => 'irrelevant',
                    'password' => PASSWORD,
                    'password-confirmation' => PASSWORD,
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertBadRequest();

    // Ensure that the reset token is removed on successful reset
    $this->assertDatabaseMissing('password_resets', [
        'email' => 'notevenhere@domain.com',
    ]);
});

it('requires a valid email address', function () {
    $this
        ->postJson('api/v1/password/reset', [
            'data' => [
                'attributes' => [
                    'email' => 'not-an-email',
                    'token' => 'irrelevant',
                    'password' => PASSWORD,
                    'password-confirmation' => PASSWORD,
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertUnprocessable();

    // Ensure that the reset token is removed on successful reset
    $this->assertDatabaseMissing('password_resets', [
        'email' => 'not-an-email',
    ]);
});
