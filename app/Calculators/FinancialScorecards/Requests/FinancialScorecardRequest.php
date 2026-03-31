<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Requests;

use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Calculators\Requests\CalculatorInputRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;

class FinancialScorecardRequest extends CalculatorInputRequest
{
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
            'collectedIncomeExpenseAdjustments' => [
                'sometimes',
                'array',
            ],
            'collectedIncomeExpenseAdjustments.*.id' => [
                'required',
                'string',
            ],
            'collectedIncomeExpenseAdjustments.*.description' => [
                'nullable',
                'string',
            ],
            'collectedIncomeExpenseAdjustments.*.periods' => [
                'array',
            ],
            'collectedIncomeExpenseAdjustments.*.periods.*.year' => [
                'required',
                'date_format:Y',
            ],
            'collectedIncomeExpenseAdjustments.*.periods.*.amount' => [
                'required',
                'numeric',
            ],
            'collectedOtherIncomeExpenseAdjustments' => [
                'sometimes',
                'array',
            ],
            'collectedOtherIncomeExpenseAdjustments.*.id' => [
                'required',
                'string',
            ],
            'collectedOtherIncomeExpenseAdjustments.*.description' => [
                'nullable',
                'string',
            ],
            'collectedOtherIncomeExpenseAdjustments.*.periods' => [
                'array',
            ],
            'collectedOtherIncomeExpenseAdjustments.*.periods.*.year' => [
                'required',
                'date_format:Y',
            ],
            'collectedOtherIncomeExpenseAdjustments.*.periods.*.amount' => [
                'required',
                'numeric',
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
            'periods.*.amortisationAmount' => [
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
