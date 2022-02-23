<?php

namespace App\Nodifi\Services;

use App\Models\Flex\Flow;
use App\Nodifi\Service;

class InitStatusesService extends Service
{
    protected $name = 'init-statuses';
    protected $allowedActions = ['update'];
    protected $setFromClass = false;

    protected function runService()
    {
        if (!$this->setFromClass) {
            $this->setClassVars();
        }

        if (is_null($this->param)) {
            abort(400, 'Setup app flow service must contain a flow.');
        }

        $this->setupFlow();
    }

    private function setupFlow()
    {
        $flow = Flow::where('slug', $this->param)
                        ->first();

        if (is_null($flow)) {
            abort(400, 'Flow is invalid.');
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
        $this->application =  $this->data();
        $this->param       =  $this->paramValue()['flow'];
    }

    /**
     * Added to be able to force data / parameter
     * for the usage of call the service within php classes
     */
    public function setParams($param, $application)
    {
        $this->setFromClass = true;
        $this->application  = $application;
        $this->param =  $param;
    }
}
