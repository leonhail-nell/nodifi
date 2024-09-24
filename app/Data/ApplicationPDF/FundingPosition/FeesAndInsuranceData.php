<?php

declare(strict_types=1);

namespace App\Data\ApplicationPDF\FundingPosition;

use App\Enums\YesNo;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Data;

class FeesAndInsuranceData extends Data
{
    public function __construct(
        public ?string $establishmentFee,
        public ?YesNo $establishmentFeeFinanced,
        public ?string $ppsrFee,
        public ?YesNo $ppsrFeeFinanced,
        public ?string $riskFee,
        public ?YesNo $riskFeeFinanced,
        public ?string $originationFee,
        public ?YesNo $originationFeeFinanced,
        public ?string $otherBankFees,
        public ?YesNo $otherBankFeesFinanced,
        public ?string $lenderRebate,
        public ?string $totalBankFees = null,
        public ?string $totalFinancedFees = null,
        public ?string $totalUpfrontFees = null,
        public ?string $nafBeforeInsurance = null,
    ) {}

    public static function fromLoan(?Loan $loan): self
    {
        return new self(
            establishmentFee: Money::makeWhen($loan?->actual_bank_fees)?->toDollars(),
            establishmentFeeFinanced: YesNo::fromBooleanValue($loan?->bank_fees_financed) ?: YesNo::No,
            riskFee: Money::makeWhen($loan?->actual_risk_fee)?->toDollars(),
            riskFeeFinanced: YesNo::fromBooleanValue($loan?->risk_fee_financed) ?: YesNo::No,
            ppsrFee: Money::makeWhen($loan?->actual_ppsr_fee)?->toDollars(),
            ppsrFeeFinanced: YesNo::fromBooleanValue($loan?->ppsr_fee_financed) ?: YesNo::No,
            otherBankFees: Money::makeWhen($loan?->actual_other_bank_fees)?->toDollars(),
            otherBankFeesFinanced: YesNo::fromBooleanValue($loan?->other_bank_fees_financed) ?: YesNo::No,
            originationFee: ($originationFee = Money::make($loan?->actual_broker_fee ?: 0))->toDollars(),
            originationFeeFinanced: YesNo::fromBooleanValue($loan?->origination_fee_financed) ?: YesNo::No,
            totalBankFees: $loan?->total_bank_fees?->toDollars(),
            totalFinancedFees: $loan?->total_financed_fees?->toDollars(),
            totalUpfrontFees: $loan?->total_bank_fees
                ?->add($originationFee)
                ?->minus($loan?->total_financed_fees ?: 0)?->toDollars(),
            lenderRebate: Money::makeWhen($loan?->actual_lender_rebate)?->toDollars(),
            nafBeforeInsurance: $loan?->isUnsecured()
                ? null
                : $loan?->application?->purchase_payment_payout_amount?->minus($loan?->application?->purchase_deposit_trade_in_amount ?: 0)?->toDollars(),
        );
    }
}
