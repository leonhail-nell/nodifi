<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;
use Illuminate\Support\Facades\Log;
use App\Models\Application\Type;
use Illuminate\Support\Facades\Config;

/**
 * This validator allows you to make a field required if the resource
 * record is related to a specific type/kind resource.
 *
 * This validator takes the following data as a parameter:
 *
 * ```
 * {
 *   "fields" : [      <-- an array of fields on the resource that are required.
 *     "address_id"
 *   ],
 *   "kinds" : [       <-- ids of the kinds on this resource that the above fields are required.
 *     "14",
 *     "16"
 *   ]
 * }
 * ```
 *
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder`.
 */
class RequiredByKindsValidator implements ValidatorInterface
{
    private $message = '';

    public function validate($resource, array $data): bool
    {
        // If there are no types or a field to check, then the validation passes.
        if (!isset($data['kinds']) || !isset($data['fields'])) {
            $this->message = 'Validation passed.';
            return true;
        }

        // Ensure arrays are arrays.
        if (!is_array($data['kinds'])) {
            $data['kinds'] = [ $data['kinds'] ];
        }
        if (!is_array($data['fields'])) {
            $data['fields'] = [ $data['fields'] ];
        }

        // Get all types for this rule, then check if the resource has one of those types.
        $kinds = Type::whereIn('id', $data['kinds'])->get();
        $resourceKind = false;
        foreach ($kinds as $kind) {
            if ($kind->id === $resource->type_id) {
                $resourceKind = $kind;
                break;
            }
        }
        
		Log::debug($data['fields']);
		
        // If the resource has the type, check to see if the field is set.
        if ($resourceKind) {
            $fields = $data['fields'];
            $missingFields = [];

            foreach ($fields as $field) {
                // Check field exists.
                if (!isset($resource->$field) || $resource->$field === '') {
                    $missingFields[] = $field;
                }
            }

            if (count($missingFields)) {
                $this->message = 'The following fields are missing from this resource: "' . implode($missingFields, ', ') . '". They are required for this resource because it\'s kind is "' . $resourceKind->name . '".';
                return false;
            }

        }

        // If we get to here, everything is fine.
        $this->message = 'Validation passed.';
        return true;
    }

    public function message(): string
    {
        return $this->message;
    }
}
