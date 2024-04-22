<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Requests;

use App\Calculators\Enum\FinancialAnalysis\CashFlowChart;
use App\Calculators\Enum\FinancialAnalysis\FundingAndServicingChart;
use App\Calculators\Enum\FinancialAnalysis\ProfitabilityChart;
use App\Calculators\Enums\CalculatorType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateFinancialAnalysisRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return true;
        // TODO: I don't think this is working?
        // return $this->user()->can('update', $this->calculator?->analysis);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'profitability_charts' => [
                'sometimes',
                'array',
            ],
            'profitability_charts.*' => [
                Rule::enum(ProfitabilityChart::class),
            ],
            'profitability_comments' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'cash_flow_charts' => [
                'sometimes',
                'array',
            ],
            'cash_flow_charts.*' => [
                Rule::enum(CashFlowChart::class),
            ],
            'cash_flow_comments' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'funding_and_servicing_charts' => [
                'sometimes',
                'array',
            ],
            'funding_and_servicing_charts.*' => [
                Rule::enum(FundingAndServicingChart::class),
            ],
            'funding_and_servicing_comments' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'business_value' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'industry_analysis' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'observations' => [
                'sometimes',
                'nullable',
                'string',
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
