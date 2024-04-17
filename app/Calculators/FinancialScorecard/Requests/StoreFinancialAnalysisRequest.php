<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Requests;

use App\Calculators\Enum\FinancialAnalysis\CashFlowChart;
use App\Calculators\Enum\FinancialAnalysis\FundingAndServicingChart;
use App\Calculators\Enum\FinancialAnalysis\ProfitabilityChart;
use App\Models\Application\FinancialAnalysis;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFinancialAnalysisRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return $this->user()->can('create', [
            FinancialAnalysis::class,
            $this->calculator,
        ]);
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
            'profitabilty_charts.*' => [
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
}
