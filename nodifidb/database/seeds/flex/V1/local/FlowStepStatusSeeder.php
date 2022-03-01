<?php

use App\Http\Helpers\Tests\FactoryHelpers as Helper;
use Illuminate\Database\Seeder;

class FlowStepStatusSeeder extends Seeder
{
    public function run()
    {
        $application = new App\Models\Application\Application();
        $application->group()->associate(Helper::makeResource('groups'))->save();

        $flow = App\Models\Flex\Flow::find(1);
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
