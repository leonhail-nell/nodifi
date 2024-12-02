<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests\Bid;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBidDetailsRequest extends FormRequest
{
    public function rules()
    {
        return [
            'cost' => [
                'nullable',
                'string',
            ],
            'customerStatedPriorities' => [
                'nullable',
                'string',
            ],
            'customerStatedNeedsAndObjectives' => [
                'nullable',
                'string',
            ],
            'customerPersonalCircumstances' => [
                'nullable',
                'string',
            ],
            'otherRationaleOrComments' => [
                'nullable',
                'string',
            ],
            'meetsTargetMarketDetermination' => [
                'nullable',
                'boolean',
            ],
            'whyCustomerDoesNotMeetTargetMarket' => [
                'nullable',
                'string',
            ],
            'payingReferralFees' => [
                'nullable',
                'boolean',
            ],
            'referralPartnerName' => [
                'nullable',
                'string',
                'exclude_if:payingReferralFees,false',
            ],
            'referralFeeEstimate' => [
                'nullable',
                'numeric',
                'exclude_if:payingReferralFees,false',
            ],
            'referralFeeMethod' => [
                'nullable',
                Rule::enum(ReferralHubFeeType::class),
                'exclude_if:payingReferralFees,false',
            ],
            'secondaryLenderReason' => [
                'nullable',
                'string',
            ],
            'hasChangingCircumstances' => [
                'nullable',
                'boolean',
            ],
            'changingCircumstancesDetails' => [
                'nullable',
                'string',
                'exclude_if:hasChangingCircumstances,false',
            ],
        ];
    }
}
