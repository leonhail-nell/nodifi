<?php

declare(strict_types=1);

namespace App\Nodifi\Support;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Loan;
use App\Models\Application\ReferralHubAgreement;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use Spatie\LaravelData\DataCollection;

final readonly class SplitCalculator
{
    public function __construct(
        private Loan $loan,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        return new self($loan);
    }

    public function toFloat(): float
    {
        return $this->toMoney()->toFloat();
    }

    public function toMoney(): Money
    {
        return match (true) {
            filled($this->loan->actual_partner_split) => Money::make($this->loan->actual_partner_split),
            filled($agreement = $this->loan->application?->associated_referral_hub_agreement) => $this->calculatePartnerSplitFromAgreement($agreement),
            default => Money::make(0),
        };
    }

    private function calculatePartnerSplitFromAgreement(ReferralHubAgreement $agreement): Money
    {
        $agreementFee = $agreement->fees->firstWhere(
            'loan_type',
            ($this->loan->application?->isCoPilot() ?: false)
                ? ReferralHubLoanType::CommercialAssetCopilot
                : $this->loan->getAppLoanType()->toReferralHubLoanType()
        );

        return match ($agreementFee?->fee_type) {
            ReferralHubFeeType::FlatFee => $this->calculateFlatFeeBasedSplit($agreementFee->flat_fees),
            ReferralHubFeeType::Percentage => $this->calculatePercentageBasedSplit($agreementFee->percentage_fees->first()),
            default => Money::make(0),
        };
    }

    /**
     * @param  DataCollection<FlatFeeData>  $flatFees
     */
    private function calculateFlatFeeBasedSplit(DataCollection $flatFees): Money
    {
        $totalNaf = Money::make($this->loan->total_naf);

        // Check if we're above the maximum payable flat fee
        /** @var FlatFeeData|null $highestFlatFee */
        $highestFlatFee = $flatFees->first(fn (FlatFeeData $fee) => is_null($fee->maximumNaf));

        if ($highestFlatFee && $totalNaf > $highestFlatFee->minimumNaf) {
            return $highestFlatFee->feePaid;
        }

        return $flatFees
            ->where('minimumNaf', '<=', $totalNaf)
            ->where('maximumNaf', '>', $totalNaf)
            ->first()?->feePaid ?: Money::make(0);
    }

    private function calculatePercentageBasedSplit(PercentageFeeData $percentageFee): Money
    {
        $calculatedFeePaid = Money::make($this->loan->total_commissions)->multipliedBy($percentageFee->amount / 100);

        return filled($percentageFee->maximum) && $calculatedFeePaid->isGreaterThan($percentageFee->maximum)
            ? $percentageFee->maximum
            : $calculatedFeePaid;
    }
}
