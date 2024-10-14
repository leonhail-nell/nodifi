<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Requests;

use App\Enablement\Quotes\Enums\ClientRecommendationReason;
use App\Enums\LenderSlug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveBidPreferenceRequest extends FormRequest
{
    public function rules()
    {
        return [
            'lender' => [
                'required',
                Rule::enum(LenderSlug::class),
            ],
            'cost' => [
                'required',
                'string',
            ],
            'customerStatedPriorities' => [
                'required',
                'string',
            ],
            'customerStatedNeedsAndObjectives' => [
                'required',
                'string',
            ],
            'customerPersonalCircumstances' => [
                'required',
                'string',
            ],
            'otherRationaleOrComments' => [
                'required',
                'string',
            ],
            'meetsTargetMarketDetermination' => [
                'required',
                'boolean',
            ],
            'recommendationReason' => [
                'required',
                Rule::enum(ClientRecommendationReason::class),
            ],
            'whyCustomerDoesNotMeetTargetMarket' => [
                'required_if:meetsTargetMarketDetermination,false',
                'string',
            ],
        ];
    }
}
