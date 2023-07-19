<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class IndividualBeneficialOwner extends DataTransferObject
{
    public BeneficialOwner $individualBeneficialOwner;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'individualBeneficialOwner' => BeneficialOwner::fromPerson($person),
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(parent::toArray(), 'snake');
    }
}
