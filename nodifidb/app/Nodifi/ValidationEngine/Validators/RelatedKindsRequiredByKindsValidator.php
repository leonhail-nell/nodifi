<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Models\Application\Kind;
use App\Nodifi\ValidationEngine\ValidatorInterface;

/**
 * This validator checks if resource has a validatable kind related record which is based on the the resource, min, max & kinds constraints.
 *
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder` on the record level validations.
 */
class RelatedKindsRequiredByKindsValidator extends RelatedRequiredByKindsValidator implements ValidatorInterface
{
    protected $message = '';

    public function validate($record, $validation_rule): bool
    {
        // Main validation. Uses Parent Class's validate function. Has the same validation process.
        $passed = parent::validate($record, $validation_rule);

        $related_record_kinds = implode(',', $this->data['related']['kinds']);
        $this->message = $this->makeMessage($passed, "{$this->resource} of kind '{$record->kind()->first()->name}' must have {$this->descMinMax()} {$this->relationship} with 1 of these kinds: {$this->getRelatedKindsNames()}.");

        return $passed;
    }

    public function message(): string
    {
        return $this->message;
    }

    // from parent class (RelatedRequiredValidator). Called in parent class.

    protected function getRelatedRecords($record)
    {
        $related_record_kinds = $this->data['related']['kinds'];

        return $record->{$this->relationship}()->whereIn('kind_id', $related_record_kinds)->get();
    }

    protected function getRelatedKindsNames()
    {
        $kinds = $this->kinds->where('id', $this->data['related']['kinds'])->pluck('name')->toArray();
        //$kinds = Kind::whereIn('id', $this->data['related']['kinds'])->pluck('name')->toArray();

        $wrappedKinds = array_map(function ($kind) {
            return "'".$kind."'";
        }, $kinds);

        return implode(', ', $wrappedKinds);
    }
}
