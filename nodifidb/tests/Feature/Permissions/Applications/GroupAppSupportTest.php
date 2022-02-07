<?php

namespace Tests\Feature\Permissions;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class GroupAppSupportTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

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
