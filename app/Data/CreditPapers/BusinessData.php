<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use App\Models\Application\Business;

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
        return new static(
            id: $business->id,
        );
    }

    public function shouldDisplayBusiness(): bool
    {
        return $this->details
            || $this->financialScorecard
            || $this->financialAnalysis;
    }
}
