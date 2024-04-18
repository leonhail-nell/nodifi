<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use App\Models\Application\Person;

class PersonData extends Data
{
    public function __construct(
        public string $id,
        public bool $personalDetails = false,
        public bool $idInformation = false,
        public bool $creditInformation = false,
        public bool $addressHistory = false,
        public bool $assetsAndLiabilities = false,
        public bool $generalExpenses = false,
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        return new static(
            id: $person->id,
        );
    }
}
