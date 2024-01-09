<?php

declare(strict_types=1);

use App\Mail\SendMail;
use App\User;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can request a forgot password flow', function (): void {
    Mail::fake();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    /** @var \App\User $user */
    $user = User::factory()->active()->create();

    DB::table('password_resets')->insert(['email' => $user->email]);

    $this
        ->postJson('/api/v1/password/forgot-password', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'reset-url' => getNodifiCloudUrl(),
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertOk();

    // Ensures that the existing password reset record was updated, not that a second was added
    $this->assertSame(1, DB::table('password_resets')->where([
        'email' => $user->email,
    ])->count());

    $token = DB::table('password_resets')->where('email', $user->email)->value('token');

    Mail::assertSent(SendMail::class, function (SendMail $mail) use ($user, $token) {
        return $mail->hasTo($user->email)
            && Hash::check(data_get($mail->data, 'body.token'), $token)
            && data_get($mail, 'data.body.user-details.username') === $user->username
            && data_get($mail, 'data.body.user-details.email') === $user->email;
    });
});

it('can request a forgot password flow with a path', function (): void {
    Mail::fake();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    /** @var \App\User $user */
    $user = User::factory()->active()->create();

    $this
        ->postJson('/api/v1/password/forgot-password', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'reset-url' => getNodifiCloudUrl('/some/delicious/path/'),
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertOk();

    $token = DB::table('password_resets')->where('email', $user->email)->value('token');

    Mail::assertSent(SendMail::class, function (SendMail $mail) use ($user, $token) {
        return $mail->hasTo($user->email)
            && Hash::check(data_get($mail->data, 'body.token'), $token)
            && data_get($mail, 'data.body.user-details.username') === $user->username
            && data_get($mail, 'data.body.user-details.email') === $user->email;
    });
});

it('can request a forgot password flow with a query string', function (): void {
    Mail::fake();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    /** @var \App\User $user */
    $user = User::factory()->active()->create();

    $this
        ->postJson('/api/v1/password/forgot-password', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'reset-url' => getNodifiCloudUrl(null, [
                        'with-a' => 'query-parameter',
                    ]),
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertOk();

    $token = DB::table('password_resets')->where('email', $user->email)->value('token');

    Mail::assertSent(SendMail::class, function (SendMail $mail) use ($user, $token) {
        return $mail->hasTo($user->email)
            && Hash::check(data_get($mail->data, 'body.token'), $token)
            && data_get($mail, 'data.body.user-details.username') === $user->username
            && data_get($mail, 'data.body.user-details.email') === $user->email;
    });
});

it('can request a forgot password flow with a path and query string', function (): void {
    Mail::fake();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    /** @var \App\User $user */
    $user = User::factory()->active()->create();

    $this
        ->postJson('/api/v1/password/forgot-password', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'reset-url' => getNodifiCloudUrl('/some/delicious/path/', [
                        'with-a' => 'query-parameter',
                    ]),
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertOk();

    $token = DB::table('password_resets')->where('email', $user->email)->value('token');

    Mail::assertSent(SendMail::class, function (SendMail $mail) use ($user, $token) {
        return $mail->hasTo($user->email)
            && Hash::check(data_get($mail->data, 'body.token'), $token)
            && data_get($mail, 'data.body.user-details.username') === $user->username
            && data_get($mail, 'data.body.user-details.email') === $user->email;
    });
});

it('requires an email address', function (): void {
    $this
        ->postJson('api/v1/password/forgot-password', [], $this->authenticateAsGuest())
        ->assertStatus(400)
        ->assertJsonStructure([
            'status',
            'message',
        ]);
});

it('requires a valid email address', function (): void {
    $this
        ->postJson('api/v1/password/forgot-password', [
            'data' => [
                'email' => 'notanemail',
            ],
        ], $this->authenticateAsGuest())
        ->assertStatus(400)
        ->assertJsonStructure([
            'status',
            'message',
        ]);
});

it('requires a valid email address for the current tenant', function (): void {
    $this
        ->postJson('api/v1/password/forgot-password', [
            'data' => [
                'email' => 'michael.dyrynda@nodifi.com.au',
            ],
        ], $this->authenticateAsGuest())
        ->assertStatus(400)
        ->assertJsonStructure([
            'status',
            'message',
        ]);
});

it('requires an active email address for the current tenant', function (): void {
    User::factory()->inactive()->create([
        'email' => 'michael.dyrynda@nodifi.com.au',
    ]);

    $this
        ->postJson('api/v1/password/forgot-password', [
            'data' => [
                'email' => 'michael.dyrynda@nodifi.com.au',
            ],
        ], $this->authenticateAsGuest())
        ->assertStatus(400)
        ->assertJsonStructure([
            'status',
            'message',
        ]);
});

it('disallows poisoning of the reset url', function (): void {
    Mail::fake();

    /** @var \App\User $user */
    $user = User::factory()->active()->create();

    config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

    $this
        ->postJson('api/v1/password/forgot-password', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'reset-url' => 'https://another-tenant.nodifi.test',
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertStatus(400);

    $this
        ->postJson('api/v1/password/forgot-password', [
            'data' => [
                'attributes' => [
                    'email' => $user->email,
                    'reset-url' => 'https://nodifi.nodificloud.test',
                ],
            ],
        ], $this->authenticateAsGuest())
        ->assertOk();

    Mail::assertSent(SendMail::class, fn (Mailable $mailable) => $mailable->hasTo($user->email));
});
