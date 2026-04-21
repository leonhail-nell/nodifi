<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Requests;

use App\Calculators\Enums\FinancialScorecardImportCategory;
use App\Calculators\FinancialScorecards\Enums\DataType;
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
            'mapping.*.months' => [
                'required',
                'string',
                Rule::in(['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12']),
            ],
            'mapping.*.type' => [
                'required',
                Rule::enum(DataType::class),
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
