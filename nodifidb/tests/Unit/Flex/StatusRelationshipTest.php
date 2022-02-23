<?php

namespace Tests\Unit\Flex;

use App\Http\Helpers\Console;
use App\Models\Application\Application;
use FlexSeeder;
use FlowSeeder as Fl1T1Seeder;
use FlowStepStatusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatusRelationshipTest extends TestCase
{
    use RefreshDatabase;

    private static $application;
    private static $flow;
    private static $flowStatuses;
    private static $step;
    private static $stepStatuses;

    public function setUp(): void
    {
        parent::setUp();

        $this->markTestSkipped('Needs to be migrated to modern testing structure.');

        $this->artisan('migrate', ['--path' => 'database/migrations/tenant']);
        $this->seed(FlexSeeder::class);
        $this->seed(Fl1T1Seeder::class);
        $this->seed(FlowStepStatusSeeder::class);

        self::$application = Application::find(1);
    }

    public function testApplication()
    {
        self::$flowStatuses = self::$application->flowStatuses()->get();
        self::$stepStatuses = self::$application->stepStatuses()->get();

        Console::assertion('Application flowStatuses()', self::$flowStatuses->isNotEmpty(), false);
        Console::assertion('Application stepStatuses()', self::$stepStatuses->isNotEmpty(), false);

        $this->assertTrue(self::$flowStatuses->isNotEmpty() && self::$stepStatuses->isNotEmpty());
    }

    public function testFlowStatus()
    {
        if (self::$flowStatuses->isEmpty() && self::$flowStatuses->isEmpty()) {
            $this->assertTrue(false);
        }

        $flowStatus = self::$flowStatuses->first();
        self::$flow = $flowStatus->flow()->get();

        $application = $flowStatus->application()->get();
        $stepStatus = $flowStatus->stepStatuses()->get();

        Console::assertion('FlowStatus flow()', self::$flow->isNotEmpty(), false);
        Console::assertion('FlowStatus application()', $application->isNotEmpty(), false);
        Console::assertion('FlowStatus stepStatuses()', $stepStatus->isNotEmpty(), false);

        $this->assertTrue(self::$flow->isNotEmpty() && $application->isNotEmpty() && $stepStatus->isNotEmpty());
    }

    public function testFlow()
    {
        if (self::$flow->isEmpty()) {
            $this->assertTrue(false);
        }

        $flow = self::$flow->first();
        $statuses = $flow->statuses()->get();
        $stepStatuses = $flow->stepStatuses()->get();

        Console::assertion('Flow statuses()', $statuses->isNotEmpty(), false);
        Console::assertion('Flow stepStatuses()', $stepStatuses->isNotEmpty(), false);

        $this->assertTrue($statuses->isNotEmpty() && $stepStatuses->isNotEmpty());
    }

    public function testStepStatus()
    {
        if (self::$stepStatuses->isEmpty() && self::$stepStatuses->isEmpty()) {
            $this->assertTrue(false);
        }

        $stepStatus = self::$stepStatuses->first();

        $flowStatus = $stepStatus->flowStatus()->get();
        self::$step = $stepStatus->step()->get();
        // ! see note on model
        // $flow = $stepStatus->flow()->get();
        // $application = $stepStatus->application()->get();

        Console::assertion('StepStatus flowStatus()', $flowStatus->isNotEmpty(), false);
        Console::assertion('StepStatus step()', self::$step->isNotEmpty(), false);
        // Console::assertion("StepStatus flow()", $flow->isNotEmpty(), false);
        // Console::assertion("StepStatus application()", $application->isNotEmpty(), false);

        $this->assertTrue($flowStatus->isNotEmpty() && self::$step->isNotEmpty());
        // && $flow->isNotEmpty() && $application->isNotEmpty()
    }

    public function testStep()
    {
        if (self::$step->isEmpty()) {
            $this->assertTrue(false);
        }

        $statuses = self::$step->first()->statuses()->get();

        Console::assertion('Step statuses()', $statuses->isNotEmpty(), false);

        $this->assertTrue($statuses->isNotEmpty());
    }
}
