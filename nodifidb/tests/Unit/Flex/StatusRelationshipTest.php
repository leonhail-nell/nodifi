<?php

namespace Tests\Unit\Flex;

use App\Models\Application\Application;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Models\Flex\StepStatus;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class StatusRelationshipTest extends TenantedTestCase
{
    private $application;

    public function setUp(): void
    {
        parent::setUp();

        $this->application = new Application;
        $this->application->group()->associate(FactoryHelpers::makeResource('groups'))->save();

        $flow = Flow::firstWhere('slug', 'phpunit-test-1');

        $flow_status = new FlowStatus;
        $flow_status->application()->associate($this->application);
        $flow_status->flow()->associate($flow);
        $flow_status->current_step = 1;
        $flow_status->save();

        $step = $flow->steps()->first();

        $step_status = new StepStatus();
        $step_status->flowStatus()->associate($flow_status);
        $step_status->step()->associate($step);
        $step_status->value = 'dirty';
        $step_status->save();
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
