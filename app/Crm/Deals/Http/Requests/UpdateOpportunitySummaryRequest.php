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
                'required',
                'string',
            ],
            'settlementConditions' => [
                'required',
                'string',
            ],
        ];
    }
}
