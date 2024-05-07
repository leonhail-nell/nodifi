<?php

declare(strict_types=1);

namespace App\Data\CommercialScenarios;

use App\Data\Data;
use App\Enums\CommercialLending\Product;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FacilityData extends Data
{
    public function __construct(
        public string $key,
        public ?Product $product,
        public ?Money $existingLoan,
        public ?Money $existingRepayment,
        public ?Money $proposedLoan,
        public ?Money $proposedRepayment,
        public string $lender = '',
        /** @var string[] */
        public array $securedBy = [],
    ) {
    }

    public function proposedRepaymentInYears(): Money
    {
        return $this->proposedRepayment?->multipliedBy(12) ?: Money::make(0);
    }

    public function withKey(string $key): self
    {
        return new static(
            key: $key,
            product: $this->product,
            existingLoan: $this->existingLoan,
            existingRepayment: $this->existingRepayment,
            proposedLoan: $this->proposedLoan,
            proposedRepayment: $this->proposedRepayment,
            lender: $this->lender,
            securedBy: $this->securedBy,
        );
    }

    public function replaceSecurity(string $securityToReplace, string $replaceWith): self
    {
        return new static(
            key: $this->key,
            product: $this->product,
            existingLoan: $this->existingLoan,
            existingRepayment: $this->existingRepayment,
            proposedLoan: $this->proposedLoan,
            proposedRepayment: $this->proposedRepayment,
            lender: $this->lender,
            securedBy: array_map(
                fn ($key) => $key === $securityToReplace ? $replaceWith : $key,
                $this->securedBy
            ),
        );
    }
}
