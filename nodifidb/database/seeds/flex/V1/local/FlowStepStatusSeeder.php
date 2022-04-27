<?php

use App\Models\Application\Application;
use App\Models\Flex\Flow;
use Illuminate\Database\Seeder;
use Tests\Concerns\FactoryHelpers;

class FlowStepStatusSeeder extends Seeder
{
    public function run()
    {
        $application = new Application;
        $application->group()->associate(FactoryHelpers::makeResource('groups'))->save();

        $flow = Flow::firstWhere('slug', 'phpunit-test-1');
        $flow_status = new App\Models\Flex\FlowStatus();

        $flow_status->application()->associate($application);
        $flow_status->flow()->associate($flow);
        $flow_status->current_step = 1;
        $flow_status->save();

        $step = $flow->steps()->first();
        $step_status = new App\Models\Flex\StepStatus();

        $step_status->flowStatus()->associate($flow_status);
        $step_status->step()->associate($step);
        $step_status->value = 'dirty';
        $step_status->save();
    }
}
