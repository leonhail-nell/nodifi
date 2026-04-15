<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class IndicativeValuationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'periods' => [
                'required',
                'array',
            ],
            'periods.*.year' => [
                'required',
                'date_format:Y',
            ],
            'periods.*.ebitdaMultiplier' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if (! $this->calculator->isFinancialScorecard()) {
                    $validator->errors()->add(
                        'calculator',
                        'Indicative validation may only be calculated for a Financial Scorecard.'
                    );
                }
            },
        ];
    }
}
