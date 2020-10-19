<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;
use App\Http\Helpers\DataHelpers;

/**
 * This validator checks if resource has a particular related record based on the the resource, min and max constraints
 *
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder` on the record level validations.
 */

class RelatedRequiredValidator extends Validator
{
    protected $data;
    protected $resource;
    protected $relationship;
    protected $min;
    protected $max;

    public function validate($record, $validation_rule): bool
    {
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
        $this->setData($rule);

        $relatedRecord = $this->getRelatedRecords($resource);

        if ($this->isValidatable($resource)) {
            $this->passed = $this->withinMinCount($relatedRecord) && $this->withinMaxCount($relatedRecord);
        }

        $this->message = $this->makeMessage($this->passed, "{$this->resource} must have {$this->descMinMax()} {$this->relationship}(s)");
    }

    private function setData($rule)
    {
        $this->resource = $rule->resource;
        $this->data = $rule->data;

        $related = $this->data['related'];

        $this->relationship = $related['relationship'];
        $this->min = $related['min'];
        $this->max = $related['max'];
    }

    private function withinMinCount($record)
    {
        $count = count($record);
        $min = $this->min ?? 0;

        return $count >= $min;
    }

    private function withinMaxCount($record)
    {
        $count = count($record);

        // if max is null, then there is no maximum limit
        return is_null($this->max) || $count <= $this->max;
    }

    // overwritable - defaults to just getting the relationship
    // depends on the related {resource e.g. kinds} property
    // if validator rule data has related {resource}, we will filter relationship.
    protected function getRelatedRecords($record) {
        $isRequestResource = $record instanceof \App\Http\Helpers\JsonApi\RequestResource;
        $records = $isRequestResource ? $record->relationships($this->relationship) : $record->{$this->relationship}()->get();

        return $records;
    }

    // overwritable - defaults to true
    // depends on the validatable property of validationRule->data
    // if validator rule data has validatable, child validator class will overwrite this to suit its needs
    protected function isValidatable($record) {
        return true;
    }

}
