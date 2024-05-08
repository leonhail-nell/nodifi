<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Requests;

use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecards\Enums\CashFlowChart;
use App\Calculators\FinancialScorecards\Enums\FundingAndServicingChart;
use App\Calculators\FinancialScorecards\Enums\ProfitabilityChart;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateFinancialAnalysisRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'profitabilityCharts' => [
                'sometimes',
                'array',
            ],
            'profitabilityCharts.*' => [
                Rule::enum(ProfitabilityChart::class),
            ],
            'profitabilityComments' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'cashFlowCharts' => [
                'sometimes',
                'array',
            ],
            'cashFlowCharts.*' => [
                Rule::enum(CashFlowChart::class),
            ],
            'cashFlowComments' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'fundingAndServicingCharts' => [
                'sometimes',
                'array',
            ],
            'fundingAndServicingCharts.*' => [
                Rule::enum(FundingAndServicingChart::class),
            ],
            'fundingAndServicingComments' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'businessValue' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'industryAnalysis' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'observations' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'earningsMultiple' => [
                'sometimes',
                'nullable',
                'array',
            ],
            'earningsMultiple.*.year' => [
                'required',
                'date_format:Y',
                'afterOrEqual:'.Date::today()->startOfYear()->subYears(4),
                'beforeOrEqual:'.Date::today()->endOfYear()->addYear(),
            ],
            'earningsMultiple.*.ebitdaoMultiplier' => [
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
