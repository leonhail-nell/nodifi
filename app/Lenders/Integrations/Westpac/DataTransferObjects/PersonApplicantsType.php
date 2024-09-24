<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;

final class PersonApplicantsType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\PersonApplicantType[]|null */
    public ?array $personApplicant;

    public static function fromApplication(Application $application): self
    {
        return new self([
            'personApplicant' => PartTree::make($application)->people()->map(
                fn (Person $person) => PersonApplicantType::fromPerson($person)
            )->values()->all(),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(parent::toArray());
    }
}
