<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions\Agreement;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use App\User;
use Spatie\LaravelData\DataCollection;

class CreatePendingReferralHubAgreement
{
    public function __invoke(
        User $user,
        Group $group,
        ReferralHub $referralHub,
        /** @var \Spatie\LaravelData\DataCollection<\App\ReferralHubs\Data\ReferralFees\ReferralFeeData> $referralFees */
        DataCollection $referralFees,
    ): ReferralHubAgreement {
        $terms = $referralHub->terms()->mostRecent()->first() ?: ReferralHubAgreementTerms::default()->first();

        throw_if(is_null($terms), 'Terms cannot be found for referral hub agreement.');

        $referralHubAgreement = $referralHub->agreements()->create([
            'group_id' => $group->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'rendered_terms' => $terms->rendered(
                broker: $referralHub,
                referrer: $group,
            ),
            'created_by_id' => $user->id,
        ]);

        $referralFees->map(fn ($referralFee) => $referralHubAgreement->fees()->create(
            array_merge([
                'referral_hub_agreement_id' => $referralHubAgreement->id,
                'loan_type' => $referralFee->loanType,
            ], self::updateFeesPayload($referralFee)),
        ));

        return $referralHubAgreement;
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
