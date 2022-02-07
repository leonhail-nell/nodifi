<?php

namespace Tests\Feature\Permissions;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class TenantAppManagerTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    /** @test */
    public function can_create_a_guest_application_for_a_group_they_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function can_read_a_guest_application_for_a_group_they_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function can_update_a_guest_application_for_a_group_they_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function can_delete_a_guest_application_for_a_group_they_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function cannot_create_a_guest_application_for_a_group_they_do_not_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function cannot_read_a_guest_application_for_a_group_they_do_not_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function cannot_update_a_guest_application_for_a_group_they_do_not_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function cannot_delete_a_guest_application_for_a_group_they_do_not_own()
    {
        $this->markTestIncomplete();
    }
}
