<?php

declare(strict_types=1);

namespace Tests\Unit\Data;

use App\Data\UserData;
use App\User;
use Tests\TenantedTestCase;

/**
 * @group Data
 */
class UserDataTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_falls_back_to_username_when_name_is_empty(): void
    {
        $user = User::factory()->create([
            'first_name' => null,
            'last_name' => null,
        ]);

        $this->assertEquals(
            $user->username,
            UserData::from($user)->name,
        );
    }

    /**
     * @test
     */
    public function it_creates_a_user_with_group_data(): void
    {
        $user = User::factory()
            ->grouped()
            ->withDefaultGroup()
            ->create();

        $this->assertInstanceOf(UserData::class, $data = UserData::from($user));
        $this->assertCount(2, $data->groups);
        $this->assertEquals($user->defaultGroup->id, $data->defaultGroup->id);
    }
}
