<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Requests;

use App\Calculators\FinancialScorecard\Enums\DataType;
use App\Calculators\FinancialScorecard\Enums\PeriodType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;

class FinancialScorecardRequest extends FormRequest implements HasOpenApiSchema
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
            'businessName' => [
                'required',
                'string',
            ],
            'businessId' => [
                'required',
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
                'required',
                'array',
                'min:1',
            ],
            'periods.*.year' => [
                'required',
                'date_format:Y',
                'after_or_equal:'.Date::today()->startOfYear()->subYears(4),
                'before_or_equal:'.Date::today()->endOfYear()->addYear(),
            ],
            'periods.*.dataType' => [
                'required',
                Rule::enum(DataType::class),
            ],
            'periods.*.operatingRevenue' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.costOfGoodsSold' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.taxPaid' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.netProfitBeforeTax' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.interestPaid' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.depreciationAmount' => [
                'required',
                'numeric',
                'min:0',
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
                'min:0',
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
                'min:0',
            ],
            'periods.*.balanceSheet.accountsReceivable' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.balanceSheet.inventory' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.balanceSheet.fixedAssets' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.balanceSheet.totalAssets' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.balanceSheet.totalCurrentAssets' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.balanceSheet.accountsPayable' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.balanceSheet.totalLiabilities' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.balanceSheet.totalCurrentLiabilities' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.lending.currentLoans' => [
                'required',
                'numeric',
                'min:0',
            ],
            'periods.*.lending.nonCurrentLoans' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }
}
