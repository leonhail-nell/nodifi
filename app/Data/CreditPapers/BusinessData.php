<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Person;

class BusinessData extends Data
{
    public function __construct(
        public string $id,
        public bool $details = true,
        public bool $financialScorecard = true,
        public bool $financialAnalysis = true,
    ) {}

    public static function fromBusiness(Business $business): self
    {
        return new self(
            id: $business->id,
        );
    }

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person->id,
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: data_get($data, 'id'),
            details: data_get($data, 'details'),
            financialScorecard: data_get($data, 'financialScorecard'),
            financialAnalysis: data_get($data, 'financialAnalysis'),
        );
    }

    public function shouldDisplayBusiness(): bool
    {
        return $this->details
            || $this->financialScorecard
            || $this->financialAnalysis;
    }
}
