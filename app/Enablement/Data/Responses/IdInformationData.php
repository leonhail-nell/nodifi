<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\ApplicationForms\People\Data\Responses\DriversLicenceData;
use App\ApplicationForms\People\Data\Responses\MedicareData;
use App\ApplicationForms\People\Data\Responses\PassportData;
use App\ApplicationForms\People\Data\Responses\ProofOfAgeData;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IdInformationData extends Data
{
    public function __construct(
        public ?DriversLicenceData $driversLicence,
        public ?MedicareData $medicare,
        public ?PassportData $passport,
        public ?ProofOfAgeData $proofOfAge,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            driversLicence: $person->hasDriversLicence() ? DriversLicenceData::fromPerson($person) : null,
            medicare: $person->hasMedicare() ? MedicareData::fromPerson($person) : null,
            passport: $person->hasPassport() ? PassportData::fromPerson($person) : null,
            proofOfAge: $person->hasProofOfAge() ? ProofOfAgeData::fromPerson($person) : null
        );
    }
}
