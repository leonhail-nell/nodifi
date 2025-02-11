<?php

declare(strict_types=1);

namespace App\Nodifi\Services;

use App\Models\Flex\Flow;
use App\Nodifi\Service;

class InitStatusesService extends Service
{
    protected $allowedActions = ['update'];

    protected $application;

    protected $entity_id;

    protected $entity_type;

    protected $name = 'init-statuses';

    protected $param;

    protected $setFromClass = false;

    /**
     * Added to be able to force data / parameter
     * for the usage of call the service within php classes.
     */
    public function setParams($param, $application, $entity_type = null, $entity_id = null)
    {
        $this->setFromClass = true;
        $this->application = $application;
        $this->entity_type = $entity_type;
        $this->entity_id = $entity_id;
        $this->param = $param;
    }

    protected function runService()
    {
        if (! $this->setFromClass) {
            $this->setClassVars();
        }

        if (is_null($this->param)) {
            abort(400, 'Setup app flow service must contain a flow.');
        }

        $this->setupFlow();
    }

    private function setupFlow()
    {
        $flow = Flow::with('steps')->firstWhere('slug', $this->param);

        if (is_null($flow)) {
            abort(400, 'Flow is invalid.');
        }

        $flow_status = new \App\Models\Flex\FlowStatus();
        $flow_status->application()->associate($this->application);
        $flow_status->flow()->associate($flow);
        $flow_status->current_step = 1;

        if ($this->entity_type && $this->entity_id) {
            $flow_status->entity_type = $this->entity_type;
            $flow_status->entity_id = $this->entity_id;
        }
        $flow_status->save();

        foreach ($flow->steps as $step) {
            $step_status = new \App\Models\Flex\StepStatus();

            $step_status->flowStatus()->associate($flow_status);

            $step_status->step()->associate($step);
            $step_status->value = 'pristine';
            $step_status->save();
        }
    }

    private function setClassVars()
    {
        $this->application = $this->data()['application'];
        $this->entity_type = $this->data()['request']['data']['entity-type'] ?? null;
        $this->entity_id = $this->data()['request']['data']['entity-id'] ?? null;
        $this->param = $this->paramValue()['flow'];
    }
}
