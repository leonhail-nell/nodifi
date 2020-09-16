<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;
use App\Http\Helpers\DataHelpers;
use App\Models\Application\Kind;

/**
 * This validator checks if the selected validatbale is the lowest depth kind.
 *
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder` on the record level validations.
 */

class ChildKindRequiredValidator extends Validator implements ValidatorInterface
{
    
    protected $message;

    public function validate($resource, $validatable): bool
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

        $this->message = $this->makeMessage($passed, "{$this->resource} must have {$this->descMinMax()} {$this->relationship}(s)");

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
    
}
