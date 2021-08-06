<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class EvaluateStepStatesService extends Service
{
    protected $name = 'evaluate-states';

    protected $allowedActions = ['update'];

    private $app;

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

            // if ( !method_exists($this, $method) ) abort(500, "State method does not exist. [$method]");
            if ( !method_exists($this, $method) ) continue; // ! TEMP

            $stepState = $this->$method($args);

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
                    $record = $this->app->purchases();
                break;

                case 'primary-applicant-current-occupancy':

                    $primaryApplicant = $this->app->primaryApplicant();

                    if ( $primaryApplicant ) {
                        $occupancy = $primaryApplicant->occupancies()->where('occupancy_situation', 'Current');
                    }

                    $record = $occupancy ?? null;

                break;

                case 'primary-applicant-current-income':

                    $primaryApplicant = $this->app->primaryApplicant();

                    if ( $primaryApplicant ) {
                        $income = $primaryApplicant->incomes()->where('income_situation', 'Current');
                    }

                    $record = $income ?? null;

                break;
            }

            if ( $record->doesntExist() ) {
                abort(404, "Record - keyword not found [$keyword]");
            }
        }

        if ( is_null($record) ) {
            abort(404, "Record - not found " . json_encode($record));
        }

        return $record;
    }

    private function evaluate($record, $data) {

        $result = 'true';

        $operator       = $data['operator'];
        $conditionValue = $data['value'];

        // todo: check relationship and field. Should we validate this in the flow config or here?
        // - i think we should do it in the config to prevent error on api call.
        // - but how will we determine which resource and field, we'll need to update the config structure

        if ( array_key_exists('attribute', $data) ) {

            $attribute = str_replace('-', '_', $data['attribute']);

            $result = $record->where($attribute, $operator, $conditionValue)->exists();
        }

        else if ( array_key_exists('relationship', $data) ) {

            // * Better relationship alternative?
            /**
             * ,{
             * 	"operator": "=",
             * 	"relationship": "kind.id",
             * 	"record": {
             * 		"keyword": "primary-applicant-current-income"
             * 	},
             * 	"value": "12-29"
             * }
             *
             * or
             *
             * ,{
             * 	"operator": "=",
             * 	"relationship": "kind",
             * 	"attribute": "id",
             * 	"record": {
             * 		"keyword": "primary-applicant-current-income"
             * 	},
             * 	"value": "12-29"
             * }
             */
            // list($relationship, $field) = explode('.', $data['relationship']);


            $relationship = $data['relationship'];
            $id           = $conditionValue['data']['id'];

            $record = $record->first();
            $result = $record->$relationship()->where('id', $operator, $id)->exists();
        }

        // if ( array_key_exists('attribute', $data) ) {

        //     $attribute = str_replace('-', '_', $data['attribute']);

        //     $recordValue = $record->$attribute;

        //     switch ($operator) {
        //         case '=':  $result = $conditionValue === $recordValue; break;
        //         case '!=': $result = $conditionValue !== $recordValue; break;
        //         case '>':  $result = $conditionValue > $recordValue;   break;
        //         case '<':  $result = $conditionValue < $recordValue;   break;
        //         case '>=': $result = $conditionValue >= $recordValue;  break;
        //         case '<=': $result = $conditionValue <= $recordValue;  break;
        //     }
        // }
        // else if ( array_key_exists('relationship', $data) ) {

            // * Better relationship alternative?
            /**
             * ,{
             * 	"operator": "=",
             * 	"relationship": "kind.id",
             * 	"record": {
             * 		"keyword": "primary-applicant-current-income"
             * 	},
             * 	"value": "12-29"
             * }
             *
             * or
             *
             * ,{
             * 	"operator": "=",
             * 	"relationship": "kind",
             * 	"attribute": "id",
             * 	"record": {
             * 		"keyword": "primary-applicant-current-income"
             * 	},
             * 	"value": "12-29"
             * }
             */
            // list($relationship, $field) = explode('.', $data['relationship']);

        //     $relationship = $data['relationship'];
        //     $id           = $conditionValue['data']['id'];

        //     $result = $record->$relationship()->where('id', $operator, $id)->exists();
        // }

        return $result;
    }

    protected function evaluateConditions($args) {

        // dd([__FUNCTION__, $args]);

        $conditions = $args['conditions'];
        $operator   = $args['operator']; // can be AND / OR

        // when there are no conditions, we automatically 'enable' and/or 'include' this state
        if ( empty($conditions) ) return 1;

        $results = [];

        foreach ($conditions as $data) {

            $record = $this->getRecord($data['record']);

            $passed = $this->evaluate($record, $data);

            $results[] = $passed ? 'true' : 'false';
        }

        if ( $operator == 'and' ) {
            $state = in_array('false', $results) ? 0 : 1; // if any of the results is false, return 0 else 1
        }
        else if ( is_null($operator) || $operator == 'or' ) {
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