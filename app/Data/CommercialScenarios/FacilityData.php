<?php

declare(strict_types=1);

namespace App\Data\CommercialScenarios;

use App\Data\Data;
use App\Enums\CommercialLending\Product;
use App\Nodifi\Money\Money;

class FacilityData extends Data
{
    public function __construct(
        public string $key,
        public Product $product,
        public string $lender,
        public Money $existingLoan,
        public Money $existingRepayment,
        public Money $proposedLoan,
        public Money $proposedRepayment,
        /** @var string[] */
        public array $securedBy,
    ) {
    }
}
