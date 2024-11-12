<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Requests;

use App\Enums\LenderSlug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCpddPreferenceRequest extends FormRequest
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
        ];
    }
}
