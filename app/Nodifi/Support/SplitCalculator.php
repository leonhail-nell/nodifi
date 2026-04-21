<?php

declare(strict_types=1);

namespace App\Nodifi\Support;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Application;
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
        private ?ReferralHubAgreement $agreement = null,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        return new self($loan);
    }

    public static function fromLoanAndAgreement(Loan $loan, ?ReferralHubAgreement $agreement): self
    {
        return new self($loan, $agreement);
    }

    public function toFloat(): float
    {
        return $this->toMoney()->toFloat();
    }

    public function toMoney(): Money
    {
        return $this->totalSplit();
    }

    public function totalSplit(): Money
    {
        if (filled($this->loan->actual_partner_split)) {
            return Money::make($this->loan->actual_partner_split);
        }

        $agreement = $this->agreement ?: $this->loan->application?->associated_referral_hub_agreement;

        return filled($agreement)
            ? $this->calculatePartnerSplitFromAgreement($agreement)
            : Money::make(0);
    }

    public function aggregatorSplit(): Money
    {
        return $this->calculateAggregatorSplit($this->totalSplit());
    }

    public function partnerSplit(): Money
    {
        return $this->totalSplit()->minus($this->aggregatorSplit());
    }

    /**
     * Apply the aggregator's percentage split to the total partner split amount.
     * Returns the aggregator's portion.
     */
    public function calculateAggregatorSplit(Money $amount): Money
    {
        $group = $this->loan->application?->group;

        // If there's no group or no aggregator split defined, return zero
        if (! $group || is_null($group->aggregator_upfront_split)) {
            return Money::make(0);
        }

        return $amount->multipliedBy($group->aggregator_upfront_split / 100);
    }

    private function calculatePartnerSplitFromAgreement(ReferralHubAgreement $agreement): Money
    {
        /** @var Application $application */
        $application = $this->loan->application;

        $splitLoanType = match (true) {
            $application->isCoPilot() && $application->referredBy?->defaultGroup?->usesCoPilotProcessing() => ReferralHubLoanType::CommercialAssetCopilotProcessing,
            $application->isCoPilot() => ReferralHubLoanType::CommercialAssetCopilot,
            default => $this->loan->getAppLoanType()->toReferralHubLoanType()
        };

        $agreementFee = $agreement->fees->firstWhere(
            'loan_type',
            $splitLoanType
        );

        $totalPartnerSplit = match ($agreementFee?->fee_type) {
            ReferralHubFeeType::FlatFee => $this->calculateFlatFeeBasedSplit($agreementFee->flat_fees),
            ReferralHubFeeType::Percentage => $this->calculatePercentageBasedSplit($agreementFee->percentage_fees->first()),
            default => Money::make(0),
        };

        // Calculate the aggregator's split if applicable and return the remaining amount to the broker
        return $this->applyAggregatorSplit($totalPartnerSplit);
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

    /**
     * Apply the aggregator's percentage split to the total partner split amount.
     * Returns the remaining amount which is the broker's portion.
     */
    private function applyAggregatorSplit(Money $totalPartnerSplit): Money
    {
        $group = $this->loan->application?->group;

        // If there's no group or no aggregator split defined, return the full amount
        if (! $group || is_null($group->aggregator_upfront_split)) {
            return $totalPartnerSplit;
        }

        // Calculate the aggregator's portion
        $aggregatorSplit = $this->calculateAggregatorSplit($totalPartnerSplit);

        // Return the remaining amount (broker's portion)
        return $totalPartnerSplit->minus($aggregatorSplit);
    }
}
