<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;

/**
 * This validator checks what kind of resource is allowed in a polymorphic relationship.
 *
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder` on the record level validations.
 */
class PolymorphicAllowedAuxiliaryTypesValidator extends Validator
{
    protected $data;
    protected $resource;
    protected $related;
    protected $relationship;
    protected $related_resources;
    
    protected $message = '';

    // - NOT USED
    public function validate($record, $rule): bool {
        return false;
     }
    
    public function validateRequest($record, $validation_rule): void
    {
        
        $this->setData($validation_rule);
        
        $records = $record->relationships($this->relationship);
        $relationships = array_column($records,'0');
        $count = 0;
        
        foreach ($relationships as $relationship) {
            $exp_rel = explode('-',$relationship);
            $record_rel = last($exp_rel);
            if($this->related_resource == $record_rel){
                $count++;
            }
        }
        
        $this->passed = ($count==count($relationships));
        
        $this->message = $this->makeMessage($this->passed, "The {$this->relationship} relationship must only relate to aux-*-{$this->related_resource} resources.");

    }
    
    private function setData($rule)
    {
        $this->resource = $rule->resource;
        $this->data = $rule->data;

        $this->related = $this->data['related'];

        $this->relationship = $this->related['relationship'];
        $this->related_resource = $this->related['resource'];
        
    }

    public function message(): string
    {
        return $this->message;
    }
    
}
