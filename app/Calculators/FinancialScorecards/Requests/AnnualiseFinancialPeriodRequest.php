<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Requests;

use App\Calculators\FinancialScorecards\Enums\DataType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AnnualiseFinancialPeriodRequest extends FormRequest
{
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
                Rule::enum(DataType::class)->only([DataType::Interim, DataType::Annualised]),
            ],
            'numberOfMonths' => [
                'required',
                'numeric',
                'min:1',
                'max:12',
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
            'amortisationAmount' => [
                'required',
                'numeric',
                'min:0',
            ],
            'incomeExpenseAdjustments' => [
                'array',
            ],
            'incomeExpenseAdjustments.*.description' => [
                'nullable',
            ],
            'incomeExpenseAdjustments.*.amount' => [
                'nullable',
            ],
            'otherIncomeExpenseAdjustments' => [
                'array',
            ],
            'otherIncomeExpenseAdjustments.*.description' => [
                'nullable',
            ],
            'otherIncomeExpenseAdjustments.*.amount' => [
                'nullable',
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

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->alreadyAnnualised()) {
                    $validator->errors()->forget('numberOfMonths');
                }
            },
        ];
    }

    private function alreadyAnnualised(): bool
    {
        return $this->dataType === DataType::Annualised->value && $this->numberOfMonths === '12';
    }
}
