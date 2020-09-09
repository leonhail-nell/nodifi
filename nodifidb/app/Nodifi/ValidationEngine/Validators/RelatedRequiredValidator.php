<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;

/**
 * This validator checks if resource has a particular related record based on the the resource, min and max constraints
 *
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder` on the record level validations.
 */

class RelatedRequiredValidator implements ValidatorInterface
{
    private $message = '';

    protected $data;
    protected $resource;
    protected $relationship;
    protected $min;
    protected $max;

    public function validate($record, $validation_rule): bool
    {
        $this->resource = $validation_rule->resource;
        $this->data = $validation_rule->data;

        $related = $this->data['related'];

        $this->relationship = $related['relationship'];
        $this->min = $related['min'];
        $this->max = $related['max'];

        // validation

        $relatedRecord = $this->getRelatedRecords($record);

        $passed = true;

        if ($this->isValidatable($record)) {
            $passed = $this->withinMinCount($relatedRecord) && $this->withinMaxCount($relatedRecord);
        }

        $this->message = $passed ? 'Validation passed.' : ucfirst("{$this->resource} must have {$this->descMinMax()} {$this->relationship}(s)");

        return $passed;
    }

    public function message(): string
    {
        return $this->message;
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
        return $record->{$this->relationship}()->get();
    }

    // overwritable - defaults to true
    // depends on the validatable property of validationRule->data
    // if validator rule data has validatable, child validator class will overwrite this to suit its needs
    protected function isValidatable($record) {
        return true;
    }
    
    // helper for message construction (used by extended classes also)
    
    protected function descMinMax() {
		$min = $this->min ? "at least {$this->min}" : "";
		$and = ($this->min && $this->max) ? " and " : "";
		$max = $this->max ? "no more than {$this->max}" : "";
		return $min.$and.$max;
	}
}
