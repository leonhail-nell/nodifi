<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use App\Models\Application\Person;

class PersonData extends Data
{
    public function __construct(
        public string $id,
        public bool $personalDetails = true,
        public bool $idInformation = true,
        public bool $creditInformation = true,
        public bool $addressHistory = true,
        public bool $assetsAndLiabilities = true,
        public bool $incomes = true,
        public bool $generalExpenses = true,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new static(
            id: $person->id,
        );
    }

    public function shouldDisplayPerson(): bool
    {
        return $this->personalDetails
            || $this->idInformation
            || $this->creditInformation
            || $this->addressHistory
            || $this->assetsAndLiabilities
            || $this->incomes
            || $this->generalExpenses;
    }
}
