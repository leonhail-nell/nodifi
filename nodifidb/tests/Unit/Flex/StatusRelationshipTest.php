<?php

namespace Tests\Unit\Flex;

use App\Models\Application\Application;
use Database\Seeders\Flex\V1\FlexSeeder;
use Database\Seeders\Flex\V1\Flows\FlowSeeder;
use Database\Seeders\Flex\V1\Local\FlowStepStatusSeeder;
use Tests\TenantedTestCase;

/**
 * @group Flex
 * @group Slow
 */
class StatusRelationshipTest extends TenantedTestCase
{
    /** @var class-string[] */
    protected array $seeders = [
        FlexSeeder::class,
        FlowSeeder::class,
        FlowStepStatusSeeder::class,
    ];

    /** @test */
    public function it_loads_flow_and_step_statuses_through_the_application()
    {
        $application = Application::latest()->first();

        $this->assertNotEmpty($application->flowStatuses()->get());
        $this->assertNotEmpty($application->stepStatuses()->get());

        // Make sure that the flow and related statuses can be retrieved inversely
        $flowStatuses = $application->flowStatuses()->get();
        $flowStatus = $flowStatuses->first();

        $this->assertNotEmpty($flowStatus->flow()->get());
        $this->assertTrue($application->is($flowStatus->application()->first()));
        $this->assertNotEmpty($flowStatus->stepStatuses()->get());

        // Ensure that the statuses can be loaded from the flow status
        $flowStatuses = $application->flowStatuses()->get();

        $flowStatus = $flowStatuses->first();
        $flow = $flowStatus->flow()->get()->first();

        $this->assertNotEmpty($flow->statuses()->get());
        $this->assertNotEmpty($flow->stepStatuses()->get());

        // Make sure the flow status and step can be loaded from the step status
        $stepStatus = $application->stepStatuses()->first();

        $this->assertNotEmpty($stepStatus->flowStatus()->get());
        $this->assertNotEmpty($stepStatus->step()->get());

        // Make sure the statuses can be loaded from the step
        $stepStatus = $application->stepStatuses()->first();

        $this->assertNotEmpty($stepStatus->step()->first()->statuses()->get());
    }
}
