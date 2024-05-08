<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Requests;

use App\Calculators\FinancialScorecards\Enums\DataType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnualiseFinancialPeriodRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'year' => [
                'required',
                'date_format:Y',
            ],
            'dataType' => [
                'required',
                Rule::enum(DataType::class),
                Rule::in(DataType::Interim->value),
            ],
            'numberOfMonths' => [
                'required',
                'numeric',
                'min:1',
                'max:11',
            ],
            'operatingRevenue' => [
                'required',
                'numeric',
                'min:0',
            ],
            'costOfGoodsSold' => [
                'required',
                'numeric',
                'min:0',
            ],
            'netProfitBeforeTax' => [
                'required',
                'numeric',
                'min:0',
            ],
            'taxPaid' => [
                'required',
                'numeric',
                'min:0',
            ],
            'interestPaid' => [
                'required',
                'numeric',
                'min:0',
            ],
            'depreciationAmount' => [
                'required',
                'numeric',
                'min:0',
            ],
            'totalIncomeExpenseAdjustments' => [
                'required',
                'numeric',
            ],
            'ownersSalaryAdjustments' => [
                'required',
                'numeric',
            ],
            'dividends' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }
}
