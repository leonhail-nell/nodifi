<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\ValidatorInterface;
use Illuminate\Support\Facades\Log;
use App\Models\Application\Kind;
use Illuminate\Support\Facades\Config;

/**
 * This validator allows you to apply the following logic:
 *
 * IF (the resource is in a certain state)
 * THEN (the resource must also be in this state)
 * ELSE (the resource must be in this state)
 *
 * This is done by providing conditions in the data of the validator.
 * Conditions can be a function, such as 'and' or 'or', or an
 * operation, such as 'eq' and 'ne'. A function condition looks like
 * this:
 *
 * ```
 * {
 *   "function": "and",
 *   "conditions": []
 * }
 * ```
 *
 * And an operation condition looks like this:
 *
 * ```
 * {
 *   "operation": "eq",
 *   "field": "id",
 *   "value": "1"
 * }
 * ```
 *
 * These conditions can be nested to create boolean statements. For
 * example, this example checks for if a resource has a first_name of
 * "Smith" or "Doe", and has a first_name of "John":
 *
 * ```
 * {
 *   "function": "and",
 *   "conditions": [
 *     {
 *       "operation": "eq",
 *       "field": "first_name",
 *       "value": "John"
 *     },
 *     {
 *       "function": "or",
 *       "conditions": [
 *         {
 *           "operation": "eq",
 *           "field": "last_name",
 *           "value": "Smith"
 *         },
 *         {
 *           "operation": "eq",
 *           "field": "last_name",
 *           "value": "Doe"
 *         }
 *       ]
 *     }
 *   ]
 * }
 * ```
 *
 * The "value" attribute can be an array, which checks for if the operation
 * satisfies one of the values. So the above example can also be written
 * like so:
 *
 * ```
 * {
 *   "function": "and",
 *   "conditions": [
 *     {
 *       "operation": "eq",
 *       "field": "first_name",
 *       "value": "John"
 *     },
 *     {
 *       "operation": "eq",
 *       "field": "last_name",
 *       "value": [ "Smith", "Doe" ]
 *     }
 * }
 * ```
 *
 * Finally, these conditions need to be provided for the if, then, and else
 * situations. We also need to add an error message so the validator knows
 * what to tell the validation if it fails. The final data object could look
 * like this:
 *
 * ```
 * {
 *   "if": {
 *     "function": "and",
 *     "conditions": [
 *       {
 *         "operation": "eq",
 *         "field": "first_name",
 *         "value": "John"
 *       },
 *       {
 *         "operation": "eq",
 *         "field": "last_name",
 *         "value": [ "Smith", "Doe" ]
 *       }
 *     ]
 *   },
 *   "then": {
 *     "operation": "eq",
 *     "field": "middle_name",
 *     "value": "James"
 *   },
 *   "else": {
 *
 *   },
 *   "error": "If the user's name is John Smith or John Doe, then user's middle name must be James."
 * }
 * ```
 *
 * If the `if`, `then`, or `else` sections are left empty they will
 * automatically evaluate to true, such as the `else` condition
 * in the above example.
 *
 * Examples of this validator's usage can be found in the `ValidationRulesTableSeeder`.
 */
class IfThenElseConditionValidator extends Validator implements ValidatorInterface
{
    protected $message = '';

    private $booleanFunctions = [
        'and' => 'and',
        'or' => 'or',
    ];

    private $booleanOperations = [
        'eq' => 'eq',
        'neq' => 'neq',
        'gt' => 'gt',
        'gteq' => 'gteq',
        'lt' => 'lt',
        'true' => 'truey',
        'false' => 'falsey',
        'empty' => 'empty',
        'required' => 'required',
    ];

    public function validate($resource, $validation_rule): bool
    {
        $data = $validation_rule->data;
        // Make this a field variable so we can use it anywhere we like.
        $this->resource = $resource;

        // We use these variables to store the return values.
        $passed = false;
        $message = 'Validation passed.';

        // Resolve 'if' coldition.
        $ifCondition = $this->resolveBoolean($data['if']);

        // If its true, do the 'then' condition.
        if ($ifCondition) {
            $passed = $this->resolveBoolean($data['then']);
        } else {
            // Otherwise, we do the 'else' condition.
            $passed = $this->resolveBoolean($data['else']);
        }

        $this->message = ($passed) ? $message : $data['error'];
        return $passed;
    }

    public function message(): string
    {
        return $this->message;
    }

    private function resolveBoolean($data): bool
    {
        $resolved = false;

        // Return true if there's no data.
        if (empty($data)) {
            return true;
        }

        // Figure out if the statement is a condition or a function.
        if (isset($data['operator'])) {
            $resolved = $this->booleanOperation($data);
        } else {
            $resolved = $this->booleanFunction($data);
        }

        // Return the result.
        return $resolved;
    }

    /**
     * Resolves conditions such as 'equals' and 'greater than' in a
     * boolean statement.
     */
    private function booleanOperation($data): bool
    {
        // Get the field.
        $field = $this->getFieldValue($data['field']);

        // Get the operator.
        $operator = $this->booleanOperations[$data['operator']];

        // Get the comparison value.
        $values = $data['value'];
        if (!is_array($values)) {
            $values = [$values];
        }

        // Do the operation on each value.
        $bools = [];
        foreach ($values as $value) {
            $bools[] = $this->$operator($field, $value);
        }


        // If one of the operations is true, the operation succeeds.
        return $this->or($bools);
    }

    /**
     * Resolves an 'and' or 'or' in a boolean statement.
     */
    private function booleanFunction($data): bool
    {
        // Resolve each condition in the function.
        $conditions = [];
        foreach ($data['conditions'] as $condition) {
            $conditions[] = $this->resolveBoolean($condition);
        }

        // Mash them together using the function.
        $fn = $this->booleanFunctions[$data['function']];
        $result = $this->$fn($conditions);

        // Boolean result of the 'and' or 'or'.
        return $result;
    }

    private function getFieldValue($fieldName)
    {
        $resource = $this->resource;

        // Split the field name into bits based on '.'
        Log::debug('Finding value for field: ' . $fieldName);
        $fieldPath = explode('.', $fieldName);

        $value = "";

        if (count($fieldPath) > 1) {
            foreach ($fieldPath as $key => $path) {
                if ($key != (count($fieldPath) - 1)) {
                    if(isset($resource)){
                        $resource = $resource->$path()->first();
                    } else {
                        return NULL;
                    }
                } else {
                    $value = $resource->$path;
                }
            }
        } else {
            foreach ($fieldPath as $path) {
                if (isset($resource->$path)) {
                    Log::debug('Path found.');
                    $value = $resource->$path;
                } else {
                    Log::debug('The field \'' . $fieldName . '\' does not exist (or is NULL) on the resource \'' . $resource->type . '\'.');
                    return NULL;
                }
            }
        }

        return $value;
    }

    private function and(array $bools): bool
    {
        $result = true;

        foreach ($bools as $bool) {
            $result = $result && $bool;
        }

        return $result;
    }

    private function or(array $bools): bool
    {
        $result = false;

        foreach ($bools as $bool) {
            if ($bool) {
                $result = true;
            }
        }

        return $result;
    }

    private function neq($field, $value): bool
    {
        Log::debug('Boolean check: ' . $field . ' != ' . $value);
        return $field != $value;
    }

    private function eq($field, $value): bool
    {
        Log::debug('Boolean check: ' . $field . ' == ' . $value);
        return $field == $value;
    }

    private function gt($field, $value): bool
    {
        Log::debug('Boolean check: ' . $field . ' > ' . $value);
        return floatval($field) > floatval($value);
    }

    private function gteq($field, $value): bool
    {
        Log::debug('Boolean check: ' . $field . ' >= ' . $value);
        return floatval($field) >= floatval($value);
    }

    private function lt($field, $value): bool
    {
        Log::debug('Boolean check: ' . $field . ' < ' . $value);
        return floatval($field) < floatval($value);
    }

    private function truey($field, $value): bool
    {
        Log::debug('Boolean check: ' . $field . ' == true');
        return $field == true;
    }

    private function falsey($field, $value): bool
    {
        Log::debug('Boolean check: ' . $field . ' == false');
        return $field == false;
    }

    private function required($field, $value): bool
    {
        Log::debug('Boolean check: ' . $field . ' is not empty');
        return !empty($field);
    }

    private function empty($field, $value): bool
    {
        Log::debug('Boolean check: ' . $field . ' is empty');
        return empty($field);
    }
}
