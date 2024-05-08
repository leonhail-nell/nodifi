<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Requests;

use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Validator;

class IndicativeValuationRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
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
                'afterOrEqual:'.Date::today()->startOfYear()->subYears(4),
                'beforeOrEqual:'.Date::today()->endOfYear()->addYear(),
            ],
            'periods.*.ebitdaoMultiplier' => [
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
