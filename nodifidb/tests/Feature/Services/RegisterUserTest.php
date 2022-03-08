<?php

namespace Tests\Feature\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\TenantUserHelpers;
use Illuminate\Support\Facades\Auth;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class RegisterUserTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_can_register_a_new_user()
    {
        $next = Resources::getModel('users')->nextId();
        $username = "hoity.otoity.{$next}";

        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Hoity',
                    'last-name' => "O'Toity",
                    'email' => 'hoity.otoity@nodifi.com.au',
                    'password' => 'Secret123!',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertCreated()
            ->assertJsonStructure([
                'message',
                'data' => [
                    'user-id',
                    'user-username',
                ],
            ])
            ->assertJsonMissing(['password']);

        /** @var \App\User $user */
        $user = Resources::getModel('users')
            ->with('groups', 'roles', 'userSetting')
            ->firstWhere('username', $username);

        $this->assertInstanceOf(Resources::getClass('users'), $user);
        $this->assertTrue($user->groups->isEmpty());
        $this->assertTrue($user->hasRole('registered'));
        $this->assertTrue($user->userSetting->where([
            'bid' => 0,
            'b2b' => 0,
        ])->exists());

        $this->assertTrue(Auth::guard('web')->attempt([
            'username' => $username,
            'password' => 'Secret123!',
        ]));
    }

    /**
     * @test
     * @dataProvider invalidCreationUsers
     */
    public function it_only_registers_users_for_authorised_requests(string $actor)
    {
        $username = TenantUserHelpers::createUsername('Invalid', 'User');

        $this
            ->postJson(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Invalid',
                    'last-name' => 'User',
                    'email' => 'invalid.user@nodifi.com.au',
                    'password' => 'Secret123!',
                ],
            ], $this->authenticateAs($this->resolveActor($actor)))
            ->assertForbidden();

        $this->assertTrue(Resources::getModel('users')->where('username', $username)->doesntExist());
    }

    public function invalidCreationUsers(): array
    {
        return [
            'registered user' => ['user'],
            'group app manager' => ['group_app_manager'],
            'tenant app manager' => ['tenant_app_manager'],
        ];
    }

    /** @test */
    public function it_requires_first_name_to_register_a_user()
    {
        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'last-name' => 'Prince',
                    'email' => 'prince.nofirstname@purple.com',
                    'password' => 'Secret123!',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('first-name');
    }

    /** @test */
    public function it_requires_last_name_to_register_a_user()
    {
        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Michael',
                    'email' => 'michael@nolastname.com',
                    'password' => 'Secret123!',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('last-name');
    }

    /** @test */
    public function it_requires_an_email_to_register_a_user()
    {
        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Dave',
                    'last-name' => 'Longbottom',
                    'password' => 'Secret123!',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('email');
    }

    /** @test */
    public function it_requires_a_valid_email_to_register_a_user()
    {
        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Dave',
                    'last-name' => 'Longbottom',
                    'email' => 'dave.longbottom',
                    'password' => 'Secret123!',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('email');
    }

    /** @test */
    public function it_requires_a_unique_email_to_register_a_user()
    {
        FactoryHelpers::factory('users')->state('active')->create([
            'email' => 'dave.longbottom@nodifi.com.au',
        ]);

        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Dave',
                    'last-name' => 'Longbottom',
                    'email' => 'dave.longbottom@nodifi.com.au',
                    'password' => 'Secret123!',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('email');
    }

    /** @test */
    public function it_can_reuse_an_email_address_if_the_account_is_inactive()
    {
        FactoryHelpers::factory('users')->state('inactive')->create([
            'email' => 'dave.longbottom@nodifi.com.au',
        ]);

        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Dave',
                    'last-name' => 'Longbottom',
                    'email' => 'dave.longbottom@nodifi.com.au',
                    'password' => 'Seceret123!',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertCreated();
    }

    /** @test */
    public function it_requires_a_password_to_register_a_user()
    {
        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Michael',
                    'last-name' => 'Dyrynda',
                    'email' => 'michael.dyrynda@nodifi.com.au',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('password');
    }

    /**
     * @test
     * @dataProvider invalidPasswordProvider
     */
    public function it_requires_a_valid_password_to_register_a_user(string $password, string $error = null)
    {
        $response = $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Michael',
                    'last-name' => 'Dyrynda',
                    'email' => 'michael.dyrynda@nodifi.com.au',
                    'password' => $password,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        if (is_null($error)) {
            $response->assertCreated();
        } else {
            $response->assertJsonValidationErrors(['password' => $error]);
        }
    }

    public function invalidPasswordProvider(): array
    {
        return [
            'too short' => ['secrets', 'The password must be at least 8 characters.'],
            'lowercase' => ['lowercase', 'The password must contain at least one uppercase and one lowercase letter.'],
            'uppercase' => ['uppercase', 'The password must contain at least one uppercase and one lowercase letter.'],
            'number' => ['Secrets!', 'The password must contain at least one number.'],
            'symbol' => ['Secret123', 'The password must contain at least one symbol.'],
            'valid' => ['Pas$word1', null],
        ];
    }
}
