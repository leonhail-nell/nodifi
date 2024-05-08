<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Requests;

use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Calculators\Requests\CalculatorInputRequest;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;

class FinancialScorecardRequest extends CalculatorInputRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'businessName' => [
                'string',
                'nullable',
            ],
            'businessId' => [
                'nullable',
                'string',
            ],
            'numberOfPeriods' => [
                'required',
                'numeric',
            ],
            'periodType' => [
                'required',
                Rule::enum(PeriodType::class),
            ],
            'periods' => [
                'present',
                'array',
            ],
            'periods.*.year' => [
                'required',
                'date_format:Y',
                'after_or_equal:'.Date::create(year: 2000)->startOfYear(),
                'before_or_equal:'.Date::today()->endOfYear()->addYear(4),
            ],
            'periods.*.dataType' => [
                'required',
                Rule::enum(DataType::class),
            ],
            'periods.*.operatingRevenue' => [
                'required',
                'numeric',
            ],
            'periods.*.costOfGoodsSold' => [
                'required',
                'numeric',
            ],
            'periods.*.taxPaid' => [
                'required',
                'numeric',
            ],
            'periods.*.netProfitBeforeTax' => [
                'required',
                'numeric',
            ],
            'periods.*.interestPaid' => [
                'required',
                'numeric',
            ],
            'periods.*.depreciationAmount' => [
                'required',
                'numeric',
            ],
            'periods.*.totalIncomeExpenseAdjustments' => [
                'required',
                'numeric',
            ],
            'periods.*.ownersSalaryAdjustments' => [
                'required',
                'numeric',
            ],
            'periods.*.dividends' => [
                'required',
                'numeric',
            ],
            'periods.*.balanceSheet.numberOfMonths' => [
                'required',
                'numeric',
                'min:1',
                'max:12',
            ],
            'periods.*.balanceSheet.cash' => [
                'required',
                'numeric',
            ],
            'periods.*.balanceSheet.accountsReceivable' => [
                'required',
                'numeric',
            ],
            'periods.*.balanceSheet.inventory' => [
                'required',
                'numeric',
            ],
            'periods.*.balanceSheet.fixedAssets' => [
                'required',
                'numeric',
            ],
            'periods.*.balanceSheet.totalAssets' => [
                'required',
                'numeric',
            ],
            'periods.*.balanceSheet.totalCurrentAssets' => [
                'required',
                'numeric',
            ],
            'periods.*.balanceSheet.accountsPayable' => [
                'required',
                'numeric',
            ],
            'periods.*.balanceSheet.totalLiabilities' => [
                'required',
                'numeric',
            ],
            'periods.*.balanceSheet.totalCurrentLiabilities' => [
                'numeric',
                'nullable',
            ],
            'periods.*.lending.currentLoans' => [
                'required',
                'numeric',
            ],
            'periods.*.lending.nonCurrentLoans' => [
                'required',
                'numeric',
            ],
        ];
    }
}
