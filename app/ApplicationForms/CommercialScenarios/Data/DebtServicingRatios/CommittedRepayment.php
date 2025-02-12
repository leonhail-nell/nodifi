<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios;

use App\Enums\CommercialLending\Product;
use App\Models\Application\CommercialScenarioFacility;
use App\Nodifi\Money\Money;

final readonly class CommittedRepayment
{
    public function __construct(
        public Product $proposedProduct,
        public Money $proposedAnnualRepayment,
    ) {}

    public static function fromFacility(CommercialScenarioFacility $facility): self
    {
        return new self(
            proposedProduct: $facility->proposed_product ?: Product::Other,
            proposedAnnualRepayment: $facility->proposed_annual_repayment,
        );
    }
}
