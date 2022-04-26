<?php

namespace Tests\Feature;

use App\Models\Mail\SendMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ForgotPasswordTest extends TenantedTestCase
{
    /** @test */
    public function it_can_request_a_forgot_password_flow()
    {
        Mail::fake();

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        /* @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active')->create();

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

        $this->assertSame(1, DB::table('password_resets')->where([
            'email' => $user->email,
        ])->count());

        $token = DB::table('password_resets')->where('email', $user->email)->value('token');

        Mail::assertSent(SendMail::class, function (SendMail $mail) use ($user, $token) {
            return $mail->hasTo($user->email)
                && Hash::check(data_get($mail->data, 'body.token'), $token)
                && data_get($mail, 'data.body.user-details.username') === $user->username
                && data_get($mail, 'data.body.user-details.email') === $user->email
                && Str::startsWith(data_get($mail, 'data.body.reset-url'), 'https://nodifi.nodificloud.test?token');
        });
    }

    /** @test */
    public function it_can_request_a_forgot_password_flow_with_a_path()
    {
        Mail::fake();

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        /* @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active')->create();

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
                && data_get($mail, 'data.body.user-details.email') === $user->email
                && Str::startsWith(data_get($mail, 'data.body.reset-url'), 'https://nodifi.nodificloud.test/some/delicious/path?token');
        });
    }

    /** @test */
    public function it_can_request_a_forgot_password_flow_with_a_query_string()
    {
        Mail::fake();

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        /* @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active')->create();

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
                && data_get($mail, 'data.body.user-details.email') === $user->email
                && Str::startsWith(data_get($mail, 'data.body.reset-url'), 'https://nodifi.nodificloud.test/?with-a=query-parameter&token=');
        });
    }

    /** @test */
    public function it_can_request_a_forgot_password_flow_with_a_path_and_query_string()
    {
        Mail::fake();

        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        /* @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active')->create();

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
                && data_get($mail, 'data.body.user-details.email') === $user->email
                && Str::startsWith(data_get($mail, 'data.body.reset-url'), 'https://nodifi.nodificloud.test/some/delicious/path/?with-a=query-parameter&token=');
        });
    }

    /** @test */
    public function it_requires_an_email_address()
    {
        $this
            ->postJson('api/v1/password/forgot-password', [], $this->authenticateAsGuest())
            ->assertStatus(400)
            ->assertJsonStructure([
                'status',
                'message',
            ]);
    }

    /** @test */
    public function it_requires_a_valid_email_address()
    {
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
    }

    /** @test */
    public function it_requires_a_valid_email_address_for_the_current_tenant()
    {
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
    }

    /** @test */
    public function it_requires_an_active_email_address_for_the_current_tenant()
    {
        FactoryHelpers::factory('users')->state('inactive')->create([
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
    }

    /** @test */
    public function it_disallows_poisoning_of_the_reset_url()
    {
        /** @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active')->create();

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
    }
}
