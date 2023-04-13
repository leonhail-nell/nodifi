<?php

namespace App\Nodifi\StateMethods\Traits;

use Illuminate\Support\Facades\Log;

trait EvaluateConditionsMethod
{
    protected function evaluateConditions($args)
    {
        $operator = $args['operator'] ?? 'and'; // can be AND / OR. Default: and
        $conditions = $args['conditions'];

        // when there are no conditions, we automatically 'enable' and/or 'include' this state
        if (empty($conditions)) {
            return 1;
        }

        $results = [];

        foreach ($conditions as $data) {
            if ($data['conditions'] ?? false) {
                $result = $this->evaluateConditions($data);

                $results[] = $result === 1 ? 'true' : 'false';
            } else {
                $record = $this->getRecord($data['record']);

                // - if record doesn't exist yet in current step, resolve to false by default.
                $passed = $record ? $this->evaluate($record, $data) : false;

                $results[] = $passed ? 'true' : 'false';
            }
        }

        if ($operator == 'and') {
            $state = in_array('false', $results) ? 0 : 1; // if any of the results is false, return 0 else 1
        } elseif ($operator == 'or') {
            $state = in_array('true', $results) ? 1 : 0; // if any of results is true, return 1 else 0
        }

        /*
         * state can be either 0 or 1
         *
         * where:
         * 1 = enabled / included state
         * 0 = disabled / not included state
         */

        return $state ?? 0;
    }

    private function getRecord($data)
    {
        $record = null;

        if ($keyword = $data['keyword'] ?? false) {
            $record = $this->getRecordByKeyword($keyword);
        }

        if (is_null($record) || (is_object($record) && $record->doesntExist())) {
            Log::info('StateMethod Warning: Record - not found', array_merge(['application' => $this->app->id, 'current-step' => $this->currentStep->id], $data));

            $record = null;
        }

        return $record;
    }

    private function getRecordByKeyword($name)
    {
        switch ($name) {
            case 'purchase':

                $record = $this->app->purchases()->first();

                break;

            case 'primary-applicant':

                $record = $this->app->primaryApplicant();

                break;

            case 'primary-applicant-current-occupancy':

                $primaryApplicant = $this->app->primaryApplicant();

                if ($primaryApplicant) {
                    $occupancy = $primaryApplicant->occupancies()->where('occupancy_situation', 'Current')->first();
                }

                $record = $occupancy ?? null;

                break;

            case 'primary-applicant-current-income':

                $primaryApplicant = $this->app->primaryApplicant();

                if ($primaryApplicant) {
                    $income = $primaryApplicant->incomes()->where('income_situation', 'Current')->first();
                }

                $record = $income ?? null;

                break;

            default:
                abort(500, "EvaluateConditions error: Record-keyword not found $name");
                break;
        }

        return $record;
    }

    private function evaluate($record, $data)
    {
        $operator = $data['operator'];
        $conditionValue = $data['value'];

        if (! array_key_exists('attribute', $data)) {
            abort(500, "Step State Error: Missing attribute on condition [Step: {$this->currentStep->name}]");
        }

        $attribute = str_replace('-', '_', $data['attribute']);

        if ($relationship = $data['relationship'] ?? false) {
            $result = $record->$relationship()->where($attribute, $operator, $conditionValue)->exists();
        } else {
            /**
             * ! note:.
             *
             * - when "where" is used on a record (e.g. Person), it searches the whole resource again.
             * - so here we filter that using the record's ID and we now return a query builder
             * - now we can now use the where(attribute, operator, value) feature
             */
            $result = $record->where('id', $record->id)->where($attribute, $operator, $conditionValue)->exists();
        }

        return $result;
    }
}
