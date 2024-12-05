<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use Illuminate\Support\Collection;

class RealignReferralHubFees
{
    public function __invoke(ReferralHub $referralHub, ?Collection $loanTypes = null): void
    {
        /**
         * @var \Illuminate\Support\Collection<array-key, \App\Enums\ReferralHubs\ReferralHubLoanType> $nonExistingFees
         */
        $nonExistingFees = $loanTypes?->diff($referralHub->fees->pluck('loan_type.value'))->map(ReferralHubLoanType::from(...)) ?: $referralHub->loan_types;
        $nonExistingFees->each(fn ($loanType) => $referralHub->fees()->create([
            'loan_type' => $loanType,
            'referral_hub_id' => $referralHub->id,
            'fee_type' => ReferralHubFeeType::FlatFee,
            'flat_fees' => match ($loanType) {
                ReferralHubLoanType::CommercialAssetCopilot => null,
                default => $loanType->getDefaultFlatFees(),
            },
            'percentage_fees' => match ($loanType) {
                ReferralHubLoanType::CommercialAssetCopilot => $loanType->getDefaultPercentageFees(),
                default => null,
            },
        ]));

        if (filled($loanTypes)) {
            // Delete extra fees that are not in the updated loan types
            $referralHub->fees->reject(fn ($fee) => $loanTypes->contains($fee->loan_type->value))->each->delete();
        }
    }
}
