<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests\Cpdd;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCpddDetailsRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'recommendationReason' => [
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
                'max:255',
                'exclude_if:meetsTargetMarketDetermination,true',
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
            'referralFeeMethod' => [
                'nullable',
                Rule::enum(ReferralHubFeeType::class),
                'exclude_if:payingReferralFees,false',
            ],
            'referralFeeEstimate' => [
                'nullable',
                'numeric',
                'exclude_if:payingReferralFees,false',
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
