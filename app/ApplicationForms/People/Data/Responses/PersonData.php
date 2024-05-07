<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PersonData extends Data
{
    public function __construct(
        public ?string $id,
        public ?string $applicationGuid,
        public PersonalDetailsData $personalDetails,
        public DependantsData $dependants,
        public CitizenshipInformationData $citizenshipInformation,
        public IdInformationData $idInformation,
        public CreditInformationData $creditInformation,
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        return new static(
            id: $person?->id,
            applicationGuid: $person?->application?->guid,
            personalDetails: PersonalDetailsData::from($person),
            dependants: DependantsData::from($person),
            citizenshipInformation: CitizenshipInformationData::from($person),
            idInformation: IdInformationData::from($person),
            creditInformation: CreditInformationData::from($person)
        );
    }
}
