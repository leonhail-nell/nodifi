<?php

namespace Tests\Unit\Flex;

use App\Models\Application\Application;
use FlexSeeder;
use FlowSeeder as Fl1T1Seeder;
use FlowStepStatusSeeder;
use Tests\TenantedTestCase;

class StatusRelationshipTest extends TenantedTestCase
{
    /** @var class-string[] */
    protected array $seeders = [
        FlexSeeder::class,
        Fl1T1Seeder::class,
        FlowStepStatusSeeder::class,
    ];

    private $application;

    public function setUp(): void
    {
        parent::setUp();

        $this->application = Application::latest()->first();
    }

    public function testApplication()
    {
        $this->assertNotEmpty($this->application->flowStatuses()->get());
        $this->assertNotEmpty($this->application->stepStatuses()->get());
    }

    public function testFlowStatus()
    {
        $flowStatuses = $this->application->flowStatuses()->get();
        $flowStatus = $flowStatuses->first();

        $this->assertNotEmpty($flowStatus->flow()->get());
        $this->assertTrue($this->application->is($flowStatus->application()->first()));
        $this->assertNotEmpty($flowStatus->stepStatuses()->get());
    }

    public function testFlow()
    {
        $flowStatuses = $this->application->flowStatuses()->get();

        $flowStatus = $flowStatuses->first();
        $flow = $flowStatus->flow()->get()->first();

        $this->assertNotEmpty($flow->statuses()->get());
        $this->assertNotEmpty($flow->stepStatuses()->get());
    }

    public function testStepStatus()
    {
        $stepStatus = $this->application->stepStatuses()->first();

        $this->assertNotEmpty($stepStatus->flowStatus()->get());
        $this->assertNotEmpty($stepStatus->step()->get());
    }

    public function testStep()
    {
        $stepStatus = $this->application->stepStatuses()->first();

        $this->assertNotEmpty($stepStatus->step()->first()->statuses()->get());
    }
}
