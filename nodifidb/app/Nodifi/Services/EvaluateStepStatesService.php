<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Nodifi\StateMethods\StateMethod;

class EvaluateStepStatesService extends Service
{
    protected $name = 'evaluate-states';

    protected $allowedActions = ['update'];

    protected function runService() {
        $this->process();
    }

    public function process() {

        $flowStatus = $this->data();

        $this->app       = $flowStatus->application;
        $stepStatuses    = $flowStatus->stepStatuses;
        $stepsWithStates = self::getStepWithStates($flowStatus->flow);

        foreach($stepStatuses as $stepStatus) {

            $stepWithState = $stepsWithStates->where('id', $stepStatus->step->id)->first();

            // check if the step-status doesn't belong to the step with state
            if ( is_null($stepWithState) ) continue;

            $this->currentStep = $stepStatus->step;

            $this->evaluateStepState($stepStatus, $stepWithState['states']);
        }
    }

    public static function getStepWithStates($flow) {

        $flowConfig = json_decode($flow->config, true);
        $flowSteps = $flowConfig['flow']['steps'];

        $steps = array_filter($flowSteps, function($step) {
            return $step['states'] ?? false;
        });

        return collect(array_map(function($step) {
            return [
                'id'     => $step['id'],
                'states' => $step['states'],
            ];
        }, $steps));
    }

    private function evaluateStepState($status, $states) {

        // * where $type can be 'included' / 'enabled'
        foreach ($states as $type => $data) {

            $serverMethods = array_filter($data['methods'], function($method) {
                return $method['side'] == 'server';
            });

            $stepState = $this->runMethods($serverMethods);

            $status->$type = $stepState;
        }

        $status->save();
    }

    private function runMethods($data) {

        foreach ($data as $methodData) {

            $method = $methodData['name'];
            $args   = json_decode($methodData['arguments'], true);

            $stateMethod = new StateMethod($this->app, $this->currentStep);
            $stepState = $stateMethod->run($method, $args);

            // - for now, when one of the methods fails, it'll no longer do the consequent methods
            if ($stepState === 0) break;
        }

        // by default we 'enable' and/or 'include' the step.
        return $stepState ?? 1;
    }
}