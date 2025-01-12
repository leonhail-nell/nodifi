<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Cpdd;

use App\Enablement\Http\Requests\Cpdd\UpdateCpddDetailsRequest;
use App\Models\Application\Application;
use Gate;

class UpdateCpddDetailsController
{
    public function __invoke(Application $application, UpdateCpddDetailsRequest $request)
    {
        Gate::allowIf(
            condition: $application->requiresCpdd(),
            message: 'Application does not require a credit proposal disclosure document.'
        );

        $application->creditProposalDisclosure
            ? $application->creditProposalDisclosure->update([
                'tmd_client_fit' => $request->boolean('meetsTargetMarketDetermination'),
                'tmd_client_recommendation_reason' => $request->input('recommendationReason'),
                'tmd_client_recommendation_reason_other' => $request->validated('whyCustomerDoesNotMeetTargetMarket'),
                'referral_payment' => $request->boolean('payingReferralFees'),
                'referral_partner_name' => $request->validated('referralPartnerName'),
                'referral_fee_estimate' => $request->validated('referralFeeEstimate'),
                'referral_fee_method' => $request->validated('referralFeeMethod'),
                'has_changing_circumstances' => $request->input('hasChangingCircumstances'),
                'changing_circumstances_details' => $request->input('changingCircumstancesDetails'),
            ])
            : $application->creditProposalDisclosure()->create([
                'tmd_client_fit' => $request->boolean('meetsTargetMarketDetermination'),
                'tmd_client_recommendation_reason' => $request->input('recommendationReason'),
                'tmd_client_recommendation_reason_other' => $request->validated('whyCustomerDoesNotMeetTargetMarket'),
                'referral_payment' => $request->boolean('payingReferralFees'),
                'referral_partner_name' => $request->validated('referralPartnerName'),
                'referral_fee_estimate' => $request->validated('referralFeeEstimate'),
                'referral_fee_method' => $request->validated('referralFeeMethod'),
                'has_changing_circumstances' => $request->input('hasChangingCircumstances'),
                'changing_circumstances_details' => $request->input('changingCircumstancesDetails'),
            ]);

        return response()->noContent();
    }
}
