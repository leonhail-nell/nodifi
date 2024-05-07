<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Visa;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CitizenshipInformationData extends Data
{
    public function __construct(
        public ?Country $primaryCountryOfCitizenship,
        public ?Country $secondaryCountryOfCitizenship,
        public ?DateTimeImmutable $visaExpiryDate,
        public ?Visa $visaType,
    ) {
    }

    public static function fromPerson(Person $person)
    {
        return new static(
            primaryCountryOfCitizenship: Country::whenFilled($person->primary_country_of_citizenship),
            secondaryCountryOfCitizenship: Country::whenFilled($person->secondary_country_of_citizenship),
            visaExpiryDate: $person->visa_expiry_date,
            visaType: Visa::whenFilled($person->visa)
        );
    }
}
