<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class MedicareData extends Data
{
    public function __construct(
        public string $number,
        public ?DateTimeImmutable $expiryDate,
        public string $cardPosition,
        public ?MedicareColourOfCard $cardType,
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        return new static(
            number: $person->medicare_number ?: '',
            expiryDate: $person->medicare_expiry,
            cardPosition: (string) $person->medicare_position_on_card ?: '',
            cardType: $person->medicare_colour_of_card
        );
    }
}
