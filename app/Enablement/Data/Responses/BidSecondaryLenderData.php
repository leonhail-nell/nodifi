<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\LenderData;
use App\Enums\LoanTerm;
use App\Models\Application\BidLender;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class BidSecondaryLenderData extends Data
{
    public function __construct(
        public ?Money $requiredLoanAmount,
        public ?LenderData $lender,
        public ?LoanTerm $loanTerm,
        public ?Money $balloon,
        public ?string $customerRate,
        public ?string $baseRate,
        public ?Money $brokerageIncGst,
        public ?PaymentTerm $paymentTerms,
        public ?Money $monthlyRepayment,
        public ?Money $monthlyAccountKeepingFee,
        public ?Money $originationFee,
        public ?Money $establishmentFee,
        public ?Money $riskFee,
        public ?Money $ppsrFee,
    ) {}

    public static function fromBidLender(?BidLender $bidLender): self
    {
        return new self(
            requiredLoanAmount: Money::makeWhen($bidLender?->required_loan_amount),
            lender: LenderData::tryFrom(Lender::firstWhere('name', $bidLender?->lender_name)),
            loanTerm: LoanTerm::tryFromNull((int) $bidLender?->loan_term),
            balloon: Money::makeWhen($bidLender?->balloon_amount),
            customerRate: $bidLender?->customer_rate,
            baseRate: $bidLender?->base_rate,
            brokerageIncGst: Money::makeWhen($bidLender?->brokerage_commission),
            paymentTerms: PaymentTerm::tryFromNull($bidLender?->payment_terms),
            monthlyRepayment: Money::makeWhen($bidLender?->monthly_payment),
            monthlyAccountKeepingFee: Money::makeWhen($bidLender?->monthly_account_fee),
            originationFee: Money::makeWhen($bidLender?->origination_fee),
            establishmentFee: Money::makeWhen($bidLender?->establishment_fee),
            riskFee: Money::makeWhen($bidLender?->risk_fee),
            ppsrFee: Money::makeWhen($bidLender?->ppsr_fee),
        );
    }
}
