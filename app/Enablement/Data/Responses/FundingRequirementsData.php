<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FundingRequirementsData extends Data
{
    public function __construct(
        public ?SaleType $saleType,
        public Money $purchasePrice,
        public Money $gst,
        public Money $stampDuty,
        public Money $deposit,
        public Money $tradeInAmount,
        public Money $payoutAmount,
        public Money $requiredLoanAmount,
        public Money $upfrontPolicies,
        public Money $financedPolicies,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        $application = $loan->application;

        return new self(
            saleType: SaleType::tryFrom($loan->sale_type),
            purchasePrice: Money::make($loan->application?->purchase_price),
            gst: Money::make($application?->purchase_gst),
            stampDuty: Money::make($application?->purchase_stamp_duty),
            deposit: Money::make($application?->purchase_deposit),
            tradeInAmount: Money::make($application?->purchase_trade_in_amount),
            payoutAmount: Money::make($application?->purchase_payout_amount),
            requiredLoanAmount: Money::make($loan->actual_required_loan_amount),
            upfrontPolicies: Money::make($application?->upfront_policies_amount),
            financedPolicies: Money::make($application?->financed_policies_amount),
        );
    }
}
