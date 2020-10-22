<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;
use Illuminate\Support\Facades\Log;
use App\Models\Application\Kind;
use Illuminate\Support\Facades\Config;

/**
 * This validator allows you to make a field required if the resource
 * record is related to a specific type/kind resource.
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder`.
 */
class RequiredByKindsValidator extends Validator implements ValidatorInterface
{
    protected $message = '';

    public function validate($resource, $validation_rule): bool
    {
        $data = $validation_rule->data;
        $kindsRequired = null;
        $kindsOptional = null;
        $message = null;
        $missingField = false;
        
        // If there are no types or a field to check, then the validation passes.
        if (!isset($data['kinds']) || $validation_rule->field_id === '') {
            $this->message = 'Validation passed.';
            return true;
        } else {
            $kindsRequired = $data['kinds']['required'];
            $kindsOptional = $data['kinds']['optional'];
        }

        // Ensure arrays are arrays.
        $allKinds = array_merge($kindsRequired,$kindsOptional);

        // Get all types for this rule, then check if the resource has one of those types.
        $kinds = Kind::whereIn('id', $allKinds)->get();
        $resourceKind = false;
        foreach ($kinds as $kind) {
            if ($kind->id === $resource->kind_id) {
                $resourceKind = $kind;
                break;
            }
        }

		Log::debug($validation_rule->field()->first()->name);
        $this->message = 'Validation passed.';
        $field = $validation_rule->field()->first()->name;
        // If the resource has the kind, check to see if the field is set.
        if ($resourceKind) {
            if(in_array($resourceKind->id,$kindsRequired)){
                $assertField = (!isset($resource->$field) || $resource->$field === '') ? true : false;
                if ($assertField) {
                    $this->message = $this->makeMessage(false, "{$validation_rule->resource} of kind '{$resourceKind->name}' require the field '{$field}'.");
                    return false;
                }
            }
        } else {
            $kind = Kind::find($resource->kind_id);
            $assertField = (!isset($resource->$field) || $resource->$field === '') ? true : false;
            if (!$assertField) {
                $this->message = $this->makeMessage(false, "The field '{$field}' must be null for {$validation_rule->resource} of kind '{$kind->name}'");
                return false;
            }
        }

        // If we get to here, everything is fine.
        return true;
    }

    public function message(): string
    {
        return $this->message;
    }
}
