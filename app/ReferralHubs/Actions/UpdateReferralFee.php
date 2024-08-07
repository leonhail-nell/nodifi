<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use App\User;
use Illuminate\Support\Facades\Gate;
use Spatie\LaravelData\DataCollection;

class UpdateReferralFee
{
    public function __invoke(
        ReferralHub $referralHub,
        User $user,
        /** @var \Spatie\LaravelData\DataCollection<\App\ReferralHubs\Data\ReferralFees\ReferralFeeData> $referralFees */
        DataCollection $referralFees,
    ): ReferralHub {
        Gate::forUser($user)
            ->authorize('view-owned', ReferralHub::class);

        $referralFees->map(fn ($referralFee) => $referralHub->fees()->updateOrCreate(
            [
                'referral_hub_id' => $referralHub->id,
                'loan_type' => $referralFee->loanType,
                'fee_type' => $referralFee->feeType,
            ],
            self::updateFeesPayload($referralFee)
        ));

        return $referralHub->fresh();
    }

    private static function updateFeesPayload(ReferralFeeData $referralFee): array
    {
        if ($referralFee->feeType === ReferralHubFeeType::FlatFee) {
            return ['flat_fees' => $referralFee->fees->toArray()];
        }

        return ['percentage_fees' => $referralFee->fees->toArray()];
    }
}
