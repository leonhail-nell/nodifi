<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use App\Models\Application\Business;

class BusinessData extends Data
{
    public function __construct(
        public string $id,
        public bool $details = false,
        public bool $financialScorecard = false,
        public bool $financialAnalysis = false,
    ) {
    }

    public static function fromBusiness(Business $business): self
    {
        return new static(
            id: $business->id,
        );
    }
}
