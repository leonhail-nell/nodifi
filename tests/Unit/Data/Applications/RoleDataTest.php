<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\RoleData;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

class RoleDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_role_data_from_people()
    {
        $application = Application::factory()->commercialEntity()->create();

        $person = $application->people->first();

        $roleTest = RoleData::from($person->parentParts()?->first());

        $this->assertInstanceOf(RoleData::class, $roleTest);
    }

    /** @test */
    public function it_creates_and_returns_the_correct_role_data_from_business()
    {
        $application = Application::factory()->commercialEntity()->create();

        $business = $application->businesses->first();

        $roleTest = RoleData::from($business->parentParts()?->first());

        $this->assertInstanceOf(RoleData::class, $roleTest);
    }
}
