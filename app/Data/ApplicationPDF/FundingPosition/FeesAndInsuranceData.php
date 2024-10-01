<?php

declare(strict_types=1);

namespace App\Data\ApplicationPDF\FundingPosition;

use App\Enums\YesNo;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;

class FeesAndInsuranceData
{
    public function __construct(
        public ?Money $establishmentFee,
        public bool $establishmentFeeFinanced,
        public ?Money $ppsrFee,
        public bool $ppsrFeeFinanced,
        public ?Money $riskFee,
        public bool $riskFeeFinanced,
        public ?Money $originationFee,
        public bool $originationFeeFinanced,
        public ?Money $otherBankFees,
        public bool $otherBankFeesFinanced,
        public ?Money $lenderRebate,
        public Money $totalBankFees,
        public Money $totalFinancedFees,
        public Money $totalUpfrontFees,
    ) {}

    public static function fromLoan(?Loan $loan): self
    {
        abort_if(is_null($loan), 400, 'Application has no loan attached');

        return new self(
            establishmentFee: Money::makeWhen($loan->actual_bank_fees),
            establishmentFeeFinanced: $loan->bank_fees_financed,
            riskFee: Money::makeWhen($loan->actual_risk_fee),
            riskFeeFinanced: $loan->risk_fee_financed,
            ppsrFee: Money::makeWhen($loan->actual_ppsr_fee),
            ppsrFeeFinanced: $loan->ppsr_fee_financed,
            otherBankFees: Money::makeWhen($loan->actual_other_bank_fees),
            otherBankFeesFinanced: $loan->other_bank_fees_financed,
            originationFee: ($originationFee = Money::make($loan->actual_broker_fee ?: 0)),
            originationFeeFinanced: $loan->origination_fee_financed,
            totalBankFees: $loan->total_bank_fees,
            totalFinancedFees: $loan->total_financed_fees,
            totalUpfrontFees: $loan->total_bank_fees
                ->add($originationFee)
                ->minus($loan->total_financed_fees),
            lenderRebate: Money::makeWhen($loan->actual_lender_rebate),
        );
    }

    public function toArray(): array
    {
        return [
            'establishmentFee' => $this->establishmentFee?->toDollars(),
            'establishmentFeeFinanced' => YesNo::fromBooleanValue($this->establishmentFeeFinanced)?->value ?: YesNo::No->value,
            'riskFee' => $this->riskFee?->toDollars(),
            'riskFeeFinanced' => YesNo::fromBooleanValue($this->riskFeeFinanced)?->value ?: YesNo::No->value,
            'ppsrFee' => $this->ppsrFee?->toDollars(),
            'ppsrFeeFinanced' => YesNo::fromBooleanValue($this->ppsrFeeFinanced)?->value ?: YesNo::No->value,
            'otherBankFees' => $this->otherBankFees?->toDollars(),
            'otherBankFeesFinanced' => YesNo::fromBooleanValue($this->otherBankFeesFinanced)?->value ?: YesNo::No->value,
            'originationFee' => $this->originationFee?->toDollars(),
            'originationFeeFinanced' => YesNo::fromBooleanValue($this->originationFeeFinanced)?->value ?: YesNo::No->value,
            'totalBankFees' => $this->totalBankFees->toDollars(),
            'totalFinancedFees' => $this->totalFinancedFees->toDollars(),
            'totalUpfrontFees' => $this->totalUpfrontFees->toDollars(),
            'lenderRebate' => $this->lenderRebate?->toDollars(),
        ];
    }
}
