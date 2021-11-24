<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;

/**
 * This validator checks what kind of resource is allowed in a polymorphic relationship.
 *
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder` on the record level validations.
 */
class PolymorphicAllowedTypesValidator extends Validator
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
            if(in_array($relationship,$this->related_resources)){
                $count++;
            }
        }
        
        $this->passed = ($count!=0);
        
        $this->message = $this->makeMessage($this->passed, "{$this->resource} must only have these related resources: {$this->getRelatedResourcesNames()}.");

    }
    
    private function setData($rule)
    {
        $this->resource = $rule->resource;
        $this->data = $rule->data;

        $this->related = $this->data['related'];

        $this->relationship = $this->related['relationship'];
        $this->related_resources = $this->related['resources'];
        
    }

    public function message(): string
    {
        return $this->message;
    }
    
    private function getRelatedResourcesNames(){
        return implode(", ",$this->related_resources);
    }
    
}
