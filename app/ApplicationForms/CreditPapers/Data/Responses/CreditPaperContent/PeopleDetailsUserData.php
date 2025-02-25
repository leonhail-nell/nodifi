<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PeopleDetailsUserData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $personalDetails,
        public bool $idInformation,
        public bool $creditInformation,
        public bool $addressHistory,
        public bool $assetsAndLiabilities,
        public bool $incomes,
        public bool $generalExpenses,
    ) {}

    public static function fromCreditPaperData(
        CreditPapers\PersonData $personData,
    ): self {
        $person = Person::findOrFail($personData->id);

        return new self(
            id: $person->id,
            name: $person->display_name,
            personalDetails: $personData->personalDetails,
            idInformation: $personData->idInformation,
            creditInformation: $personData->creditInformation,
            addressHistory: $personData->addressHistory,
            assetsAndLiabilities: $personData->assetsAndLiabilities,
            incomes: $personData->incomes,
            generalExpenses: $personData->generalExpenses,
        );
    }
}
