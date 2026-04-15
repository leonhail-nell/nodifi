<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Requests;

use App\Calculators\Enums\CalculatorType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ShowFinancialAnalysisRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->calculator->type !== CalculatorType::FinancialScorecard) {
                    $validator->errors()->add(
                        'calculator',
                        vsprintf('Financial analysis is only applicable to calculators of type `%s`', [
                            CalculatorType::FinancialScorecard->value,
                        ])
                    );
                }
            },
        ];
    }
}
