<?php

namespace Tests\Feature\Permissions;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class AdminTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    /** @test */
    public function can_create_a_guest_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function can_read_a_guest_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function can_update_a_guest_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function can_delete_a_guest_application()
    {
        $this->markTestIncomplete();
    }
}
