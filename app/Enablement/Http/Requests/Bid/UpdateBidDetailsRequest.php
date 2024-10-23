<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests\Bid;

use Illuminate\Foundation\Http\FormRequest;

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
            'secondaryLenderReason' => [
                'nullable',
                'string',
            ],
        ];
    }
}
