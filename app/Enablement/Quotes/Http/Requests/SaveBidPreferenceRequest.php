<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Requests;

use App\Enums\LenderSlug;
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
            'whyCustomerDoesNotMeetTargetMarket' => [
                'required_if:meetsTargetMarketDetermination,false',
                'string',
            ],
        ];
    }
}
