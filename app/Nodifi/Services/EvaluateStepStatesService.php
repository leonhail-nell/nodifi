<?php

namespace App\Nodifi\Services;

use App\Models\Application\Application;
use App\Models\Flex\Flow;
use App\Models\Flex\StepStatus;
use App\Nodifi\Service;
use App\Nodifi\StateMethods\StateMethod;
use Illuminate\Support\Collection;

class EvaluateStepStatesService extends Service
{
    // - if you want to prioritise states, add them here
    const STATE_PRIORITIES = [
        'included',
        'enabled',
    ];

    protected $name = 'evaluate-states';

    protected $allowedActions = ['update'];

    private $app;

    private $currentStepStatus;

    private $currentStep;

    public static function getStepWithStates(Flow $flow): Collection
    {
        $flowConfig = $flow->config;
        $flowSteps = $flowConfig['flow']['steps'];

        $steps = array_filter($flowSteps, function ($step) {
            return $step['states'] ?? false;
        });

        return collect(array_map(function ($step) {
            return [
                'id' => $step['id'],
                'data' => $step['states'],
            ];
        }, $steps));
    }

    public function process()
    {
        $flowStatus = $this->data();
        $flowStatus->flow->load('stepStatuses.flowStatus.stepStatuses.step', 'stepStatuses.step');

        $this->processInitialStates($flowStatus->flow, $flowStatus->application);
    }

    public function processInitialStates(Flow $flow, Application $app): void
    {
        $this->app = $app;
        $stepsWithStates = self::getStepWithStates($flow);

        $stepStatuses = $this->stepStatusesForApplicationAndFlow($app, $flow);
        $this->evaluateStepStatuses($stepStatuses, $stepsWithStates);
    }

    protected function runService()
    {
        $this->process();
    }

    private function evaluateStepStatuses($stepStatuses, $stepsWithStates)
    {
        foreach ($stepStatuses as $stepStatus) {
            $stepStates = $stepsWithStates->firstWhere('id', $stepStatus->step->id);
            $states = $stepStates['data'] ?? null;

            // check if the step-status doesn't belong to the step with state
            if (is_null($states)) {
                continue;
            }

            $this->currentStepStatus = $stepStatus;
            $this->currentStep = $stepStatus->step;

            $this->evaluateStates($stepStatus, $states);
        }
    }

    private function stepStatusesForApplicationAndFlow(Application $application, Flow $flow)
    {
        return StepStatus::with('step', 'flowStatus.stepStatuses.step')->whereHas('flowStatus', fn ($q) => $q->where('application_id', $application->id)->where('flow_id', $flow->id))->get();
    }

    private function evaluateStates($stepStatus, $states)
    {
        $stateMethod = new StateMethod($this->app, $this->currentStep, $this->currentStepStatus);
        $orderedStates = $this->getOrderedStates($stateTypes = array_keys($states));

        foreach ($orderedStates as $state) {
            $data = $states[$state];

            $stateResult = $this->runMethods($stateMethod, $this->filterServerSideMethods($data['methods']));

            $stepStatus->$state = $stateResult;
            $stepStatus->save();
        }
    }

    private function getOrderedStates($states)
    {
        $orderedStates = array_filter(self::STATE_PRIORITIES, function ($state) use ($states) {
            return in_array($state, $states);
        });

        foreach ($states as $state) {
            if (! in_array($state, $orderedStates)) {
                $orderedStates[] = $state;
            }
        }

        return $orderedStates;
    }

    private function filterServerSideMethods($methods)
    {
        return array_filter($methods, function ($method) {
            return $method['side'] == 'server';
        });
    }

    private function runMethods(StateMethod $stateMethod, $data)
    {
        foreach ($data as $methodData) {
            $method = $methodData['name'];
            $args = ($methodData['arguments'] ?? '') ? json_decode($methodData['arguments'], true) : [];

            $stepState = $stateMethod->run($method, $args);

            // - for now, when one of the methods fails, it'll no longer do the consequent methods
            if ($stepState === 0) {
                break;
            }
        }

        // by default we 'enable' and/or 'include' the step.
        return $stepState ?? 1;
    }
}
