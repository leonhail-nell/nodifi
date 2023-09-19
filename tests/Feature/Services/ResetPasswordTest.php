<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Password;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class ResetPasswordTest extends TenantedTestCase
{
    const PASSWORD = 'ze9hie0Cuw6eiw5i*';

    /** @test */
    public function an_applicant_can_reset_their_password(): void
    {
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
            fn ($token) => $this->assertTrue($repository->exists($user, $token))
        );

        $this
            ->postJson('api/v1/password/reset', [
                'data' => [
                    'attributes' => [
                        'email' => $user->email,
                        'token' => $token,
                        'password' => self::PASSWORD,
                        'password-confirmation' => self::PASSWORD,
                    ],
                ],
            ], $this->authenticateAsGuest())
            ->assertOk();

        // Ensure that the reset token is removed on successful reset
        $this->assertFalse($repository->exists($user, $token));
    }

    /** @test */
    public function an_applicant_must_provide_their_password(): void
    {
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
            ->assertStatus(400);

        // Ensure that the reset token is removed on successful reset
        $this->assertDatabaseMissing('password_resets', [
            'email' => $user->email,
        ]);
    }

    /** @test */
    public function an_applicant_must_confirm_their_password(): void
    {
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
            fn ($token) => $this->assertTrue($repository->exists($user, $token))
        );

        $this
            ->postJson('api/v1/password/reset', [
                'data' => [
                    'attributes' => [
                        'email' => $user->email,
                        'token' => $token,
                        'password' => self::PASSWORD,
                        'password-confirmation' => 'not-secret',
                    ],
                ],
            ], $this->authenticateAsGuest())
            ->assertStatus(400);

        // Ensure that the reset token is removed on successful reset
        $this->assertTrue($repository->exists($user, $token));
    }

    /** @test */
    public function it_requires_a_valid_password_reset_token(): void
    {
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
                        'password' => self::PASSWORD,
                        'password-confirmation' => self::PASSWORD,
                    ],
                ],
            ], $this->authenticateAsGuest())
            ->assertStatus(400);

        $this->assertSame($user->password, $user->fresh()->password);
    }

    /** @test */
    public function it_requires_a_password_reset_token(): void
    {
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
                        'password' => self::PASSWORD,
                        'password-confirmation' => self::PASSWORD,
                    ],
                ],
            ], $this->authenticateAsGuest())
            ->assertStatus(400);

        $this->assertSame($user->password, $user->fresh()->password);
    }

    /**
     * @test
     *
     * @dataProvider resetTokenProvider
     */
    public function it_requires_a_non_empty_password_reset_token(?string $token): void
    {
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
                        'password' => self::PASSWORD,
                        'password-confirmation' => self::PASSWORD,
                    ],
                ],
            ], $this->authenticateAsGuest())
            ->assertStatus(400);

        $this->assertSame($user->password, $user->fresh()->password);
    }

    public function resetTokenProvider(): iterable
    {
        yield 'Empty string' => [''];
        yield 'Null' => [null];
        yield 'Just a space' => [' '];
        yield 'Multiple spaces' => ['    '];
    }

    /** @test */
    public function it_requires_an_active_password_reset_token(): void
    {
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
                            'password' => self::PASSWORD,
                            'password-confirmation' => self::PASSWORD,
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
    }

    /** @test */
    public function it_requires_an_active_user_to_reset_password(): void
    {
        /** @var \App\User $user */
        $user = User::factory()->inactive()->create();

        $this
            ->postJson('api/v1/password/reset', [
                'data' => [
                    'attributes' => [
                        'email' => $user->email,
                        'token' => 'irrelevant',
                        'password' => self::PASSWORD,
                        'password-confirmation' => self::PASSWORD,
                    ],
                ],
            ], $this->authenticateAsGuest())
            ->assertStatus(400);

        // Ensure that the reset token is removed on successful reset
        $this->assertDatabaseMissing('password_resets', [
            'email' => $user->email,
        ]);
    }

    /** @test */
    public function it_requires_a_user_that_exists(): void
    {
        $this
            ->postJson('api/v1/password/reset', [
                'data' => [
                    'attributes' => [
                        'email' => 'notevenhere@domain.com',
                        'token' => 'irrelevant',
                        'password' => self::PASSWORD,
                        'password-confirmation' => self::PASSWORD,
                    ],
                ],
            ], $this->authenticateAsGuest())
            ->assertStatus(400);

        // Ensure that the reset token is removed on successful reset
        $this->assertDatabaseMissing('password_resets', [
            'email' => 'notevenhere@domain.com',
        ]);
    }

    /** @test */
    public function it_requires_a_valid_email_address(): void
    {
        $this
            ->postJson('api/v1/password/reset', [
                'data' => [
                    'attributes' => [
                        'email' => 'not-an-email',
                        'token' => 'irrelevant',
                        'password' => self::PASSWORD,
                        'password-confirmation' => self::PASSWORD,
                    ],
                ],
            ], $this->authenticateAsGuest())
            ->assertStatus(400);

        // Ensure that the reset token is removed on successful reset
        $this->assertDatabaseMissing('password_resets', [
            'email' => 'not-an-email',
        ]);
    }
}
