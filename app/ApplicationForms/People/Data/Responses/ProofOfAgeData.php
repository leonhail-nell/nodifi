<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\State;

class ProofOfAgeData extends Data
{
    public function __construct(
        public string $number,
        public ?State $issuingState,
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        return new static(
            number: $person->proof_of_age_card_number ?: '',
            issuingState: State::whenFilled($person->proof_of_age_card_state),
        );
    }
}
