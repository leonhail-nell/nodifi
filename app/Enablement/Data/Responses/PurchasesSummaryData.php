<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PurchasesSummaryData extends Data
{
    public function __construct(
        public bool $showPolicies,
        public Money $totalAssets,
        public Money $totalAssetsFinanced,
        public Money $totalPolicies,
        public Money $totalPoliciesFinanced,
        public Money $totalRequiredLoanAmount,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $policies = ($application->loan?->isPolicyProductType())
            ? $application->policies
            : collect();

        return new self(
            showPolicies: $application->loan?->isPolicyProductType() ?? false,
            totalAssets: Money::make($application->purchases->sum->purchase_price),
            totalAssetsFinanced: Money::make($application->purchases->sum->recalculated_required_loan_amount),
            totalPolicies: Money::make($policies->sum->purchase_price),
            totalPoliciesFinanced: Money::make($policies->filter->is_financed->sum->purchase_price),
            totalRequiredLoanAmount: Money::make($application->loan?->actual_required_loan_amount),
        );
    }
}
