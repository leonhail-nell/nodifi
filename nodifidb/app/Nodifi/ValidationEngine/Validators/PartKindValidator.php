<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\ValidationEngine\Validators\RelatedRequiredValidator;
use App\Nodifi\ValidationEngine\ValidatorInterface;
use App\Models\Application\Kind;

/**
 * This validator checks if resource has a particular kind and a particular related record, min, max & kinds constraints
 *
 * Examples of this validator's usage can be found in the `ValidationRulesSeeder` on the record level validations.
 */
class PartKindValidator extends RelatedRequiredValidator implements ValidatorInterface
{
    protected $message = '';

    // by default we don't allow other resources to be filled by kinds of parts hence the min and max 0
    // since, at the moment of writing, only loans, businesses, people, and references can be related to parts
    // so unless stated in a rule, the resource will fail if it's related to a part
    private $minVal = 0;
    private $maxVal = 0;

    public function validate($record, $validation_rule): bool
    {
        $this->setMinMax($record, $validation_rule->data);

        // Main validation. Uses Parent Class's validate function. Has the same validation process.
        $passed = parent::validate($record, $validation_rule);

        $this->message = $this->makeMessage($passed, $this->errorMessage($record));

        return $passed;
    }

    public function message(): string
    {
        return $this->message;
    }

    protected function min(): ?int
    {
        return $this->minVal;
    }

    protected function max(): ?int
    {
        return $this->maxVal;
    }

    private function setMinMax($record, $ruleData)
    {
        $kind = $record->kind()->first();
        $validatable = $ruleData['validatable'];

        // kind of part is mandatory
        if ($data = $this->kindIs('required', $kind->id, $validatable))
        {
            $this->minVal = $data['min'];
            $this->maxVal = $data['max'];
        }
        // kind of part is optional
        else if ($this->kindIs('optional', $kind->id, $validatable))
        {
            $this->minVal = null;
            $this->maxVal = null;
        }
    }

    private function kindIs($name, $kind_id, $container)
    {
        if (!isset($container[$name])) return [];

        $container = $container[$name];
        $data = array_filter($container, function($item) use ($kind_id) {
            return in_array($kind_id, $item['kinds']);
        });

        return array_pop($data);
    }

    private function errorMessage($record)
    {
        $resource = $this->resource;
        $recordKind = $record->kind()->first()->name;
        $range = $this->descMinMax();
        $relationship = $this->relationship;

        $kinds = Resources::getClass('kinds');
        $relatedKinds = [];
        foreach($this->data['related']['kinds'] as $kindId)
        {
            $name = $kinds::find($kindId)->name;
            $relatedKinds[] = "'$name'";
        }
        $relatedKinds = implode(', ', $relatedKinds);

        return "$resource of kind '$recordKind' must have $range $relationship of kind(s) $relatedKinds.";
    }
}
