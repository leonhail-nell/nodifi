<?php

namespace Database\Factories\Application;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHubAgreement;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\ReferralHubAgreementFee>
 */
class ReferralHubAgreementFeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'referral_hub_agreement_id' => ReferralHubAgreement::factory(),
        ];
    }

    public function flatFee(): self
    {
        return $this->state([
            'fee_type' => ReferralHubFeeType::FlatFee,
            'flat_fees' => [
                new FlatFeeData(
                    minimumNaf: Money::make(0),
                    maximumNaf: Money::make(1_000),
                    feePaid: Money::make(100),
                ),
                new FlatFeeData(
                    minimumNaf: Money::make(1_000),
                    maximumNaf: Money::make(5_000),
                    feePaid: Money::make(250),
                ),
                new FlatFeeData(
                    minimumNaf: Money::make(5_000),
                    maximumNaf: null,
                    feePaid: Money::make(500),
                ),
            ],
        ]);
    }

    public function percentage(): self
    {
        return $this->state([
            'fee_type' => ReferralHubFeeType::Percentage,
            'percentage_fees' => [
                new PercentageFeeData(
                    amount: 10,
                    maximum: Money::make(10_000),
                ),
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

    public function coPilot(): self
    {
        return $this->state([
            'loan_type' => ReferralHubLoanType::CommercialAssetCopilot,
        ]);
    }

    public function coPilotProcessing(): self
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
