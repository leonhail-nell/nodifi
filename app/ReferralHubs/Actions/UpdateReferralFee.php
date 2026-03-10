<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use App\User;
use Illuminate\Support\Facades\Gate;

class UpdateReferralFee
{
    public function __invoke(
        ReferralHub $referralHub,
        User $user,
        /** @var array<\App\ReferralHubs\Data\ReferralFees\ReferralFeeData> $referralFees */
        array $referralFees,
    ): ReferralHub {
        Gate::forUser($user)
            ->authorize('view-owned', ReferralHub::class);

        array_map(fn ($referralFee) => $referralHub->fees()->updateOrCreate([
            'referral_hub_id' => $referralHub->id,
            'loan_type' => $referralFee->loanType,
        ], self::updateFeesPayload($referralFee)), $referralFees);

        $referralHub->syncReferralHubLoanTypes();

        return $referralHub->fresh();
    }

    private static function updateFeesPayload(ReferralFeeData $referralFee): array
    {
        if ($referralFee->feeType === ReferralHubFeeType::FlatFee) {
            return [
                'fee_type' => ReferralHubFeeType::FlatFee,
                'flat_fees' => $referralFee->fees,
                'percentage_fees' => null,
            ];
        }

        return [
            'fee_type' => ReferralHubFeeType::Percentage,
            'flat_fees' => null,
            'percentage_fees' => $referralFee->fees,
        ];
    }
}
