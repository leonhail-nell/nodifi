<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Nodifi\ValidationEngine\Validators\RelatedRequiredValidator;
use App\Nodifi\ValidationEngine\ValidatorInterface;
use App\Models\Application\Kind;

/**
 * This validator checks if resource has a particular kind and a particular related record, min, max & kinds constraints
 *
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder` on the record level validations.
 */
class RelatedRequiredByKindsValidator extends RelatedRequiredValidator implements ValidatorInterface
{
    private $message = '';

    protected $validatable_kind_ids;

    public function validate($record, $validation_rule): bool
    {
        // Main validation. Uses Parent Class's validate function. Has the same validation process.
        $passed = parent::validate($record, $validation_rule);

        $this->validatable_kind_ids = implode(',', $this->data['validatable']['kinds']);
        $this->message = $passed ? 'Validation passed.' : ucfirst("{$this->resource} of kind '{$record->kind()->first()->name}' must have {$this->descMinMax()} {$this->relationship}.");

        return $passed;
    }

    public function message(): string
    {
        return $this->message;
    }

    // from parent class. Called in parent class.
    
    protected function isValidatable($record)
    {
        $record_kind = $record->kind()->first();
        $validatable = $record_kind && in_array($record_kind->id, $this->data['validatable']['kinds']);

        return $validatable;
    }
}
