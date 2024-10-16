<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests\Bid;

use App\Enablement\Quotes\Enums\ClientRecommendationReason;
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
            'recommendationReason' => [
                'nullable',
                Rule::enum(ClientRecommendationReason::class),
            ],
            'whyCustomerDoesNotMeetTargetMarket' => [
                'nullable',
                'string',
            ],
        ];
    }
}
