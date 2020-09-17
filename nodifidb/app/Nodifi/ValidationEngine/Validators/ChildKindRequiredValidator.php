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

    public function validate($resource): bool
    {
        
        $passed = true;
        $fail_message = null;
        
        if(isset($resource->kind))
        {
            $kind = Kind::find($resource->kind->id);
            $children = $kind->children()->pluck('name');

            $passed = $children->isEmpty();
            
            $fail_message = ucfirst($resource->type)." of kind `".$kind->name."` require a sub-selection of 1 of these kinds: `".$children->implode("`,`")."`";
        }

        $this->message = $this->makeMessage($passed, $fail_message);
        
        return $passed;
    }

    public function message(): string
    {
        return $this->message;
    }
    
}
