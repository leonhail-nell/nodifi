<?php

namespace Database\Seeders\Flex\V1\Local;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Models\Flex\StepStatus;
use Illuminate\Database\Seeder;

class FlowStepStatusSeeder extends Seeder
{
    public function run(): void
    {
        $application = Application::create();
        $application->group()->associate(Group::factory()->create())->saveQuietly();

        $flow = Flow::firstWhere('slug', 'phpunit-test-1');

        $flow_status = new FlowStatus();
        $flow_status->application()->associate($application);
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
}
