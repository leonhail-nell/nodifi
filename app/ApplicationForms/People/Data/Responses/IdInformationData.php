<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IdInformationData extends Data
{
    public function __construct(
        public DriversLicenceData $driversLicence,
        public MedicareData $medicare,
        public PassportData $passport,
        public ProofOfAgeData $proofOfAge,
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        return new static(
            driversLicence: DriversLicenceData::from($person),
            medicare: MedicareData::from($person),
            passport: PassportData::from($person),
            proofOfAge: ProofOfAgeData::from($person)
        );
    }
}
