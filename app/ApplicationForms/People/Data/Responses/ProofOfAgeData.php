<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\State;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ProofOfAgeData extends Data
{
    public function __construct(
        public string $number,
        public ?State $state,
        public bool $hasProofOfAgeInformation,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            number: $person->proof_of_age_card_number ?: '',
            state: State::whenFilled($person->proof_of_age_card_state),
            hasProofOfAgeInformation: $person->isProofOfAgePopulated(),
        );
    }
}
