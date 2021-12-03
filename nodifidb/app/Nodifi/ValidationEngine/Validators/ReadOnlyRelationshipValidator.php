<?php

/*
*
* ReadOnlyRelationshipValidator
*
* Checks 1 relationship in the payload of the resource request
* Fails validation if any data is sent to the relationship (relationship is read only).
*
*/

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;

class ReadOnlyRelationshipValidator extends Validator {


    protected $data;
    protected $resource;
    protected $relationship;
    
    protected $message = '';

    // - NOT USED
    public function validate($record, $rule): bool {
        return false;
    }

    public function validateRequest($record, $validation_rule): void
    {
        $this->setData($validation_rule);
        
        $records = $record->relationships($this->relationship);
        
        $this->passed = count($records) ? false : true;
        
        $this->message = $this->makeMessage($this->passed, "The {$this->relationship} relationship is read only.");
    }
    
    private function setData($rule)
    {
        $this->resource = $rule->resource;
        $this->data = $rule->data;
        $this->relationship = $this->data['relationship'];
    }

    public function message(): string
    {
        return $this->message;
    }


}