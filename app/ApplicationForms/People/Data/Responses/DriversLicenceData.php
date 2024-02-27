<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\State;
use DateTimeImmutable;

class DriversLicenceData extends Data
{
    public function __construct(
        public string $licenceNumber,
        public ?DateTimeImmutable $expiryDate,
        public ?State $issuingState,
        public string $cardNumber,
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        return new static(
            licenceNumber: $person->drivers_licence_number ?: '',
            expiryDate: $person->drivers_licence_expiry,
            issuingState: State::whenFilled($person->drivers_licence_state),
            cardNumber: $person->drivers_licence_card_number ?: '',
        );
    }
}
