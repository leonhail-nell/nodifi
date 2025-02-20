<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\State;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class DriversLicenceData extends Data
{
    public function __construct(
        public string $licenceNumber,
        public ?DateTimeImmutable $expiryDate,
        public ?State $state,
        public string $cardNumber,
        public bool $hasDriversLicenseInformation,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            licenceNumber: $person->drivers_licence_number ?: '',
            expiryDate: $person->drivers_licence_expiry,
            state: State::whenFilled($person->drivers_licence_state),
            cardNumber: $person->drivers_licence_card_number ?: '',
            hasDriversLicenseInformation: $person->isDriversLicencePopulated(),
        );
    }
}
