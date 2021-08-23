<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Models\Flex\Flow;

class SetupAppFlowService extends Service
{
    protected $name = 'setup-flow';
    protected $allowedActions = [ 'update' ];

    protected function runService()
    {
        $this->setClassVars();

        if (is_null($this->param)) {
            abort(400, "Setup app flow Service must contain a flow.");
        }

        $this->setupFlow();
    }

    private function setupFlow()
    {
        $flow = Flow::where('id', $this->param)
                        ->orWhere('slug', $this->param)
                        ->first();

        if (is_null($flow)) {
            abort(400, "Flow is invalid.");
        }

        $flow_status = new \App\Models\Flex\FlowStatus();
        $flow_status->application()->associate($this->application);
        $flow_status->flow()->associate($flow);
        $flow_status->current_step = 1;
        $flow_status->save();

        $steps = $flow->steps()->get();

        foreach ($steps as $step) {

            $step_status = new \App\Models\Flex\StepStatus();

            $step_status->flowStatus()->associate($flow_status);

            $step_status->step()->associate($step);
            $step_status->value = 'pristine';
            $step_status->save();

        }
    }

    private function setClassVars()
    {
        $this->application = $this->data();
        $this->param       = $this->paramValue()['flow'];
    }
}