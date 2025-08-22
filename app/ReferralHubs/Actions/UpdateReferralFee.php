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
            ],
            self::updateFeesPayload($referralFee)
        ));
        $referralHub->syncReferralHubLoanTypes();

        return $referralHub->fresh();
    }

    private static function updateFeesPayload(ReferralFeeData $referralFee): array
    {
        if ($referralFee->feeType === ReferralHubFeeType::FlatFee) {
            return [
                'fee_type' => ReferralHubFeeType::FlatFee,
                'flat_fees' => $referralFee->fees->toArray(),
                'percentage_fees' => null,
            ];
        }

        return [
            'fee_type' => ReferralHubFeeType::Percentage,
            'flat_fees' => null,
            'percentage_fees' => $referralFee->fees->toArray(),
        ];
    }
}
