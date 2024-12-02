<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Requests;

use App\Enums\LenderSlug;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveBidPreferenceRequest extends FormRequest
{
    public function rules()
    {
        return [
            'lender' => [
                'nullable',
                Rule::enum(LenderSlug::class),
            ],
            'otherLenderName' => [
                'nullable',
                'string',
                'max:255',
            ],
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
        ];
    }
}
