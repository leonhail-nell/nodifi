<?php

namespace Database\Factories\Application;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\ReferralHubFee>
 */
class ReferralHubFeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'referral_hub_id' => ReferralHub::factory(),
        ];
    }

    public function flatFee(): self
    {
        return $this->state([
            'fee_type' => ReferralHubFeeType::FlatFee,
        ]);
    }

    public function withFlatFees(): self
    {
        return $this->state([
            'flat_fees' => [
                new FlatFeeData(minimumNaf: Money::make(0), feePaid: Money::make(220), maximumNaf: Money::make(24000)),
                new FlatFeeData(minimumNaf: Money::make(24_001), feePaid: Money::make(330), maximumNaf: Money::make(49_000)),
                new FlatFeeData(minimumNaf: Money::make(49_001), feePaid: Money::make(440), maximumNaf: Money::make(99_000)),
                new FlatFeeData(minimumNaf: Money::make(99_001), feePaid: Money::make(440)),
            ],
        ]);
    }

    public function percentage(): self
    {
        return $this->state([
            'fee_type' => ReferralHubFeeType::Percentage,
        ]);
    }

    public function withPercentageFees(): self
    {
        return $this->state([
            'percentage_fees' => [
                new PercentageFeeData(30),
            ],
        ]);
    }

    public function businessFunding(): self
    {
        return $this->state([
            'loan_type' => ReferralHubLoanType::BusinessFunding,
        ]);
    }

    public function commercialAsset(): self
    {
        return $this->state([
            'loan_type' => ReferralHubLoanType::CommercialAsset,
        ]);
    }

    public function commercialAssetCopilot(): self
    {
        return $this->state([
            'loan_type' => ReferralHubLoanType::CommercialAssetCopilot,
        ]);
    }

    public function commercialAssetCopilotProcessing(): self
    {
        return $this->state([
            'loan_type' => ReferralHubLoanType::CommercialAssetCopilotProcessing,
        ]);
    }

    public function consumerAsset(): self
    {
        return $this->state([
            'loan_type' => ReferralHubLoanType::ConsumerAsset,
        ]);
    }

    public function novatedLease(): self
    {
        return $this->state([
            'loan_type' => ReferralHubLoanType::NovatedLease,
        ]);
    }

    public function personalLoan(): self
    {
        return $this->state([
            'loan_type' => ReferralHubLoanType::PersonalLoan,
        ]);
    }
}
