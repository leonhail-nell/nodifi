<?php

namespace Tests\Feature\Permissions;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Tenanted;
use Tests\TestCase;

class UserResourceTest extends TestCase
{
    use MakesJsonApiRequests;
    use Tenanted;

    /** @test */
    public function it_can_list_all_users_for_admin_users()
    {
        Passport::actingAs($this->getAdmin());

        $this
            ->withResourceType('users')
            ->doSearch()
            ->assertStatus(200)
            ->assertJsonFragment(['username' => 'testing.admin'])
            ->assertJsonFragment(['username' => 'testing.app_manager'])
            ->assertJsonFragment(['username' => 'testing.app_viewer'])
            ->assertJsonFragment(['username' => 'testing.user_manager'])
            ->assertJsonFragment(['username' => 'testing.group_user_manager'])
            ->assertJsonFragment(['username' => 'testing.user']);
    }

    /** @test */
    public function it_does_not_list_all_users_for_a_regular_user()
    {
        Passport::actingAs($this->getUser());

        $this
            ->withResourceType('users')
            ->doSearch()
            ->assertStatus(200)
            ->assertJsonFragment(['username' => 'testing.user'])
            ->assertJsonMissing(['username' => 'testing.admin'])
            ->assertJsonMissing(['username' => 'testing.app_manager'])
            ->assertJsonMissing(['username' => 'testing.app_viewer'])
            ->assertJsonMissing(['username' => 'testing.user_manager'])
            ->assertJsonMissing(['username' => 'testing.group_user_manager']);
    }
}
