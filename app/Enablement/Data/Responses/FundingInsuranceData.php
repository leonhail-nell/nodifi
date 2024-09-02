<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FundingInsuranceData extends Data
{
    public function __construct(
        public Money $establishmentFee,
        public bool $establishmentFeeFinanced,
        public Money $ppsrFee,
        public bool $ppsrFeeFinanced,
        public Money $riskFee,
        public bool $riskFeeFinanced,
        public Money $originationFee,
        public bool $originationFeeFinanced,
        public Money $otherBankFees,
        public bool $otherBankFeesFinanced,
        public Money $totalBankFees,
        public Money $totalFinancedFees,
        public Money $totalUpfrontFees,
        public Money $lenderRebate,
        public ?Money $nafBeforeInsurance,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        $isUnsecured = $loan->isUnsecured();

        return new self(
            establishmentFee: Money::make($loan->actual_bank_fees),
            establishmentFeeFinanced: $loan->bank_fees_financed,
            riskFee: Money::make($loan->actual_risk_fee),
            riskFeeFinanced: $loan->risk_fee_financed,
            ppsrFee: Money::make($loan->actual_ppsr_fee),
            ppsrFeeFinanced: $loan->ppsr_fee_financed,
            otherBankFees: Money::make($loan->actual_other_bank_fees),
            otherBankFeesFinanced: $loan->other_bank_fees_financed,
            originationFee: $originationFee = Money::make($loan->actual_broker_fee),
            originationFeeFinanced: $loan->origination_fee_financed,
            totalBankFees: $loan->total_bank_fees,
            totalFinancedFees: $loan->total_financed_fees,
            totalUpfrontFees: $loan->total_bank_fees
                ->add($originationFee)
                ->minus($loan->total_financed_fees),
            lenderRebate: Money::make($loan->actual_lender_rebate),
            nafBeforeInsurance: $isUnsecured
                ? null
                : $loan->application->purchase_payment_payout_amount->minus($loan->application->purchase_deposit_trade_in_amount),
        );
    }
}
