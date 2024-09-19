<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\ApplicationForms\People\Data\Responses\CitizenshipInformationData;
use App\ApplicationForms\People\Data\Responses\CreditInformationData;
use App\ApplicationForms\People\Data\Responses\IdInformationData;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PersonDetailsData extends Data
{
    public function __construct(
        public PersonalDetailsData $personalDetails,
        public CitizenshipInformationData $citizenshipInformation,
        public IdInformationData $idInformation,
        public CreditInformationData $creditInformation,
        public AddressHistoryData $addressHistory,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            personalDetails: PersonalDetailsData::fromPerson($person),
            citizenshipInformation: CitizenshipInformationData::fromPerson($person),
            idInformation: IdInformationData::fromPerson($person),
            creditInformation: CreditInformationData::fromPerson($person),
            addressHistory: AddressHistoryData::fromPerson($person),
        );
    }
}
