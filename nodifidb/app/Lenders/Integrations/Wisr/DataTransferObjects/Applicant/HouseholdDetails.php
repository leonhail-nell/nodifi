<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant;

use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\Wisr\MaritalStatus;
use Spatie\DataTransferObject\DataTransferObject;

final class HouseholdDetails extends DataTransferObject
{
    public ?int $dependents;

    public MaritalStatus $maritalStatus;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'maritalStatus' => MaritalStatus::from($parameters['maritalStatus']),
        ]));
    }

    public static function fromModel(Person $person): self
    {
        return new static([
            'dependents' => $person->number_of_dependants,
            'maritalStatus' => MaritalStatus::fromNodifi($person->marital_status),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'maritalStatus' => (string) $this->maritalStatus,
        ]);
    }
}
