<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Person;

final class DependentListType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\DependentType[]|null */
    public ?array $dependent;

    public static function fromPerson(Person $person): static
    {
        $dependents = array_filter(explode(',', $person->age_of_dependants ?: ''));

        return new self([
            'dependent' => DependentType::arrayOf(array_map(fn ($age, int $key) => [
                'age' => (int) $age,
            ], array_values($dependents), array_keys($dependents))),
        ]);
    }
}
