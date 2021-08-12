<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;
use Illuminate\Support\Facades\Log;

class EvaluateStepStatesService extends Service
{
    protected $name = 'evaluate-states';

    protected $allowedActions = ['update'];

    private $app;
    private $currentStep;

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

            if ( !method_exists($this, $method) ) abort(500, "Step State Error: Method doesn't exist [Method: $method]");

            $stepState = $this->$method($args);

            // - for now, when one of the methods fails, it'll no longer do the consequent methods
            if ($stepState === 0) break;
        }

        // by default we 'enable' and/or 'include' the step.
        return $stepState ?? 1;
    }

    // * can create a stateMethod class to evaluate the methods
    // * METHODS ------------------------------------------------------------------------------------------

    private function getRecord($data) {

        $record = null;

        if ($keyword = $data['keyword'] ?? false) {

            switch ($keyword) {

                case 'purchase':

                    $record = $this->app->purchases()->first();

                break;

                case 'primary-applicant':

                    $record = $this->app->primaryApplicant();

                break;

                case 'primary-applicant-current-occupancy':

                    $primaryApplicant = $this->app->primaryApplicant();

                    if ( $primaryApplicant ) {
                        $occupancy = $primaryApplicant->occupancies()->where('occupancy_situation', 'Current')->first();
                    }

                    $record = $occupancy ?? null;

                break;

                case 'primary-applicant-current-income':

                    $primaryApplicant = $this->app->primaryApplicant();

                    if ( $primaryApplicant ) {
                        $income = $primaryApplicant->incomes()->where('income_situation', 'Current')->first();
                    }

                    $record = $income ?? null;

                break;
            }
        }

        if ( is_null($record) || $record->doesntExist() ) {

            Log::info("StateMethod Warning: Record - not found", array_merge(['application' => $this->app->id, 'current-step' => $this->currentStep->id], $data));

            $record = null;
        }

        return $record;
    }

    private function evaluate($record, $data) {

        $operator       = $data['operator'];
        $conditionValue = $data['value'];

        if ( !array_key_exists('attribute', $data) ) abort(500, "Step State Error: Missing attribute on condition [Step: {$this->currentStep->name}]");

        $attribute = str_replace('-', '_', $data['attribute']);

        if ($relationship = $data['relationship'] ?? false) {

            $result = $record->$relationship()->where($attribute, $operator, $conditionValue)->exists();

        } else {

            /**
             * ! note:
             *
             * - when "where" is used on a record (e.g. Person), it searches the whole resource again.
             * - so here we filter that using the record's ID and we now return a query builder
             * - now we can now use the where(attribute, operator, value) feature
             */
            $result = $record->where('id', $record->id)->where($attribute, $operator, $conditionValue)->exists();

        }

        return $result;
    }

    protected function evaluateConditions($args) {

        $operator   = $args['operator'] ?? 'and'; // can be AND / OR. Default: and
        $conditions = $args['conditions'];

        // when there are no conditions, we automatically 'enable' and/or 'include' this state
        if ( empty($conditions) ) return 1;

        $results = [];

        foreach ($conditions as $data) {

            if ($data['conditions'] ?? false) {

                $result = $this->evaluateConditions($data);

                $results[] = $result === 1 ? 'true' : 'false';
            }
            else {

                $record = $this->getRecord($data['record']);

                // - if record doesn't exist yet in current step, resolve to false by default.
                $passed = $record ? $this->evaluate($record, $data) : false;

                $results[] = $passed ? 'true' : 'false';
            }
        }

        if ( $operator == 'and' ) {
            $state = in_array('false', $results) ? 0 : 1; // if any of the results is false, return 0 else 1
        }
        else if ( $operator == 'or' ) {
            $state = in_array('true', $results) ? 1 : 0; // if any of results is true, return 1 else 0
        }

        /**
         * state can be either 0 or 1
         *
         * where:
         * 1 = enabled / included state
         * 0 = disabled / not included state
         */

        return $state;
    }
}