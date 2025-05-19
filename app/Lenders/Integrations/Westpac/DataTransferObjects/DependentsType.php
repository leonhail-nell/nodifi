<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Person;

final class DependentsType extends DataTransferObject
{
    public ?int $numberOfDependents;

    public ?DependentListType $dependentList;

    public static function fromPerson(Person $person): static
    {
        $hasDependants = preg_match('/\d/', $person->age_of_dependants ?: '') === 1;

        return new self([
            'numberOfDependents' => $hasDependants ? $person->number_of_dependants : 0,
            'dependentList' => $hasDependants ? DependentListType::fromPerson($person) : null,
        ]);
    }

    public function toArray(): array
    {
        // We want to send that there are 0 dependents, but don't want an empty dependent list
        return array_filter(parent::toArray(), fn (mixed $value) => ! is_null($value));
    }
}
