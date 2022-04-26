<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\TenantUserHelpers;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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
    public function it_generates_a_password_reset_token()
    {
        Date::setTestNow('2022-04-26 12:35:00');

        /** @var \App\User $user */
        $user = FactoryHelpers::factory('users')->state('active')->create();

        $token = TenantUserHelpers::generatePasswordResetToken($user->email);

        $this->assertDatabaseHas('password_resets', [
            'email' => $user->email,
            'created_at' => '2022-04-26 12:35:00',
        ]);

        $hashed = DB::table('password_resets')->where('email', $user->email)->value('token');

        $this->assertTrue(Hash::check($token, $hashed));
    }
}
