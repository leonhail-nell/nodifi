<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Requests;

use App\Calculators\Enums\FinancialScorecardImportCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplyFinancialScorecardImportRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'mapping' => [
                'required',
                'array',
            ],
            'mapping.*.year' => [
                'required',
                'string',
                'date_format:Y',
            ],
            'mapping.*.scorecardCategory' => [
                'required',
                'string',
                Rule::enum(FinancialScorecardImportCategory::class),
            ],
            'mapping.*.value' => [
                'required',
                'numeric',
            ],
        ];
    }
}
