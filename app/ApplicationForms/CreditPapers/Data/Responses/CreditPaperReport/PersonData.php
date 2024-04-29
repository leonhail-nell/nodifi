<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\Person;

class PersonData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $personalDetails,
        public bool $idInformation,
        public bool $creditInformation,
        public bool $addressHistory,
        public bool $assetsAndLiabilities,
        public bool $generalExpenses,
    ) {
    }

    public static function fromPersonAndCreditPaperData(
        Person $person,
        CreditPapers\PersonData $personData,
    ): self {
        return new static(
            id: $person->id,
            name: $person->fullname() ?: "Person $person->id",
            personalDetails: $personData->personalDetails,
            idInformation: $personData->idInformation,
            creditInformation: $personData->creditInformation,
            addressHistory: $personData->addressHistory,
            assetsAndLiabilities: $personData->assetsAndLiabilities,
            generalExpenses: $personData->generalExpenses,
        );
    }
}
