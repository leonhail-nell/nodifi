<?php

namespace App\Nodifi\ValidationEngine\Validators;

use Log;

/**
 * This validator checks if resource has a particular related record based on the the resource, min and max constraints.
 *
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder` on the record level validations.
 */
class RelatedRequiredValidator extends Validator
{
    protected $data;
    protected $resource;
    protected $related;
    protected $relationship;
    protected $min;
    protected $max;

    public function validate($record, $validation_rule): bool
    {
        Log::debug("RelatedRequiredValidator - validate");

        $this->setData($validation_rule);

        // validation

        $relatedRecord = $this->getRelatedRecords($record);

        $passed = true;

        if ($this->isValidatable($record)) {
            $passed = $this->withinMinCount($relatedRecord) && $this->withinMaxCount($relatedRecord);
        }

        $this->message = $this->makeMessage($passed, "{$this->resource} must have {$this->descMinMax()} {$this->relationship}(s)");

        return $passed;
    }

    public function validateRequest($resource, $rule): void
    {
        Log::debug("RelatedRequiredValidator - validateRequest");

        $this->setData($rule);

        $relatedRecords = $this->getRelatedRecords($resource);

        if ($this->isValidatable($resource)) {
            $this->passed = $this->withinMinCount($relatedRecords) && $this->withinMaxCount($relatedRecords);
        }

        $this->message = $this->makeMessage($this->passed, "{$this->resource} must have {$this->descMinMax()} {$this->relationship}(s)");
    }

    private function setData($rule)
    {
        $this->resource = $rule->resource;
        $this->data = $rule->data;

        $this->related = $this->data['related'];

        $this->relationship = $this->related['relationship'];
        $this->min = $this->min();
        $this->max = $this->max();
    }

    private function withinMinCount($records)
    {
        $count = count($records);
        $min = $this->min ?? 0;

        return $count >= $min;
    }

    private function withinMaxCount($records)
    {
        $count = count($records);

        // if max is null, then there is no maximum limit
        return is_null($this->max) || $count <= $this->max;
    }

    // overwritable - defaults to just getting the relationship
    // depends on the related {resource e.g. kinds} property
    // if validator rule data has related {resource}, we will filter relationship.
    protected function getRelatedRecords($record)
    {
        if ($record instanceof \App\Http\Helpers\JsonApi\RequestResource) {
            $records = $record->relationships($this->relationship);

            // if the records are empty and the user is trying to update it
            // get the existing records
            if (empty($records) && $record->requestMethod() == 'update') {
                $record = $record->record();
                $records = $record->{$this->relationship}()->get();
            }
        } else {
            $records = $record->{$this->relationship}()->get();
        }

        return $records;
    }

    // overwritable - defaults to true
    // depends on the validatable property of validationRule->data
    // if validator rule data has validatable, child validator class will overwrite this to suit its needs
    protected function isValidatable($record)
    {
        return true;
    }

    /**
     * By default, it gets the min and max values from the
     * related property of the validation rule data.
     *
     * This can be override in a child class if the values are found
     * in a different location
     *
     * return type is int or null
     */
    protected function min(): ?int
    {
        return $this->related['min'];
    }

    protected function max(): ?int
    {
        return $this->related['max'];
    }
}
