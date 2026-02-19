<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOpportunitySummaryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'approvalConditions' => [
                'present',
                'nullable',
                'string',
            ],
            'settlementConditions' => [
                'present',
                'nullable',
                'string',
            ],
            'approvalDate' => [
                'nullable',
                'date',
                'before_or_equal:tomorrow',
            ],
        ];
    }
}
