<?php

namespace Tests\Unit\Models;

use App\Role;
use Tests\TenantedTestCase;

class RoleTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_active_roles()
    {
        $this->assertTrue(
            Role::active()->where('id', Role::factory()->active()->create()->id)->exists()
        );

        $this->assertTrue(
            Role::active()->where('id', Role::factory()->inactive()->create()->id)->doesntExist()
        );
    }
}
