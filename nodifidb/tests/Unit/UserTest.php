<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use App\User;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class UserTest extends TenantedTestCase
{
    /** @test */
    public function it_fetches_the_next_id()
    {
        // Get the current maximum ID value
        $latest = Resources::getModel('users')->max('id');

        // Make sure that the nextId is the current latest + 1
        $this->assertSame($latest + 1, Resources::getModel('users')->nextId());
    }

    /** @test */
    public function it_identifies_b2b_users()
    {
        tap(FactoryHelpers::factory('users')->state('b2b')->create(), function (User $user) {
            $this->assertTrue($user->isB2b());
        });

        tap(FactoryHelpers::factory('users')->create(), function (User $user) {
            $this->assertFalse($user->isB2b());
        });
    }

    /** @test */
    public function it_identifies_b2c_users()
    {
        tap(FactoryHelpers::factory('users')->state('b2c')->create(), function (User $user) {
            $this->assertTrue($user->isB2c());
        });
    }

    /** @test */
    public function it_identifies_active_users()
    {
        FactoryHelpers::factory('users')->state('active')->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $this->assertTrue(User::active()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertTrue(User::inactive()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
    }

    /** @test */
    public function it_identifies_inactive_users()
    {
        FactoryHelpers::factory('users')->state('inactive')->create([
            'email' => 'michael.dyrynda@nodifi.test',
        ]);

        $this->assertTrue(User::inactive()->where('email', 'michael.dyrynda@nodifi.test')->exists());
        $this->assertTrue(User::active()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
    }
}
