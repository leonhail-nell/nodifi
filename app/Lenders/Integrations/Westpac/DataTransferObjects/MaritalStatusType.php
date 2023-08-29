<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use Carbon\CarbonInterface;

final class MaritalStatusType extends DataTransferObject
{
    public ?Enum\MaritalStatus\MaritalStatusName $maritalStatusName;

    public ?string $maritalStatusDesc;

    public ?CarbonInterface $changeDate;

    public ?string $reference;

    public static function fromPerson(Person $person): static
    {
        return new self([
            'maritalStatusName' => Enum\MaritalStatus\MaritalStatusName::fromNodifi($person->marital_status),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(array_merge(parent::toArray(), [
            'ChangeDate' => $this->changeDate?->format('j/n/Y'),
        ])));
    }
}
