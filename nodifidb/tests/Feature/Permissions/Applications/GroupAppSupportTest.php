<?php

namespace Tests\Feature\Permissions;

use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class GroupAppSupportTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    protected User $actor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('group_app_support');
    }

    /** @test */
    public function can_create_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function can_read_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function can_update_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function cannot_delete_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function cannot_create_a_guest_application_in_another_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function cannot_read_a_guest_application_in_another_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function cannot_update_a_guest_application_in_another_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function cannot_delete_a_guest_application_in_another_group()
    {
        $this->markTestIncomplete();
    }
}
