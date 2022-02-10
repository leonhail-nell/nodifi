<?php

namespace Tests\Feature\Services;

use App\Http\Helpers\JsonApi\Resources;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class RegisterUserTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_can_register_a_new_user()
    {
        $next = Resources::getModel('users')->nextId();

        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Hoity',
                    'last-name' => "O'Toity",
                    'email' => 'hoity.otoity@nodifi.com.au',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertCreated()
            ->assertJsonStructure([
                'message',
                'data' => [
                    'user-id',
                    'username',
                ],
            ]);

        /** @var \App\User $user */
        $user = Resources::getModel('users')
            ->with('groups', 'roles', 'userSetting')
            ->firstWhere('username', "hoity.otoity.{$next}");

        $this->assertInstanceOf(Resources::getClass('users'), $user);
        $this->assertTrue($user->groups->isEmpty());
        $this->assertTrue($user->hasRole('registered'));
        $this->assertTrue($user->userSetting->where([
            'bid' => 0,
            'b2b' => 0,
        ])->exists());
    }

    /** @test */
    public function it_requires_first_name_to_register_a_user()
    {
        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'last-name' => 'Prince',
                    'email' => 'prince.nofirstname@purple.com',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('data.first-name');
    }

    /** @test */
    public function it_requires_last_name_to_register_a_user()
    {
        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Michael',
                    'email' => 'michael@nolastname.com',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('data.last-name');
    }

    /** @test */
    public function it_requires_an_email_to_register_a_user()
    {
        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Dave',
                    'last-name' => 'Longbottom',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('data.email');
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
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('data.email');
    }
}
