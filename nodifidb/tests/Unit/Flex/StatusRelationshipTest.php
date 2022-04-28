<?php

namespace Tests\Unit\Flex;

use App\Models\Application\Application;
use FlowStepStatusSeeder;
use Tests\TenantedTestCase;

class StatusRelationshipTest extends TenantedTestCase
{
    private $application;

    /** @var class-string[] */
    protected array $seeders = [
        FlowStepStatusSeeder::class,
    ];

    public function setUp(): void
    {
        parent::setUp();

        $this->application = Application::latest()->first();
    }

    /** @test */
    public function it_loads_flow_and_step_statuses_through_the_application()
    {
        $this->assertNotEmpty($this->application->flowStatuses()->get());
        $this->assertNotEmpty($this->application->stepStatuses()->get());
    }

    /** @test */
    public function it_loads_the_flow_through_the_application_and_in_reverse()
    {
        $flowStatuses = $this->application->flowStatuses()->get();
        $flowStatus = $flowStatuses->first();

        $this->assertNotEmpty($flowStatus->flow()->get());
        $this->assertTrue($this->application->is($flowStatus->application()->first()));
        $this->assertNotEmpty($flowStatus->stepStatuses()->get());
    }

    /** @test */
    public function it_loads_the_statuses_from_the_flow_via_the_application()
    {
        $flowStatuses = $this->application->flowStatuses()->get();

        $flowStatus = $flowStatuses->first();
        $flow = $flowStatus->flow()->get()->first();

        $this->assertNotEmpty($flow->statuses()->get());
        $this->assertNotEmpty($flow->stepStatuses()->get());
    }

    /** @test */
    public function it_loads_flow_status_and_step_from_the_step_status()
    {
        $stepStatus = $this->application->stepStatuses()->first();

        $this->assertNotEmpty($stepStatus->flowStatus()->get());
        $this->assertNotEmpty($stepStatus->step()->get());
    }

    /** @test */
    public function it_loads_step_status_through_the_step_in_reverse()
    {
        $stepStatus = $this->application->stepStatuses()->first();

        $this->assertNotEmpty($stepStatus->step()->first()->statuses()->get());
    }
}
