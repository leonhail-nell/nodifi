<?php

declare(strict_types=1);

namespace App\Calculators\BusinessActivityStatements\Requests;

use App\Calculators\Requests\CalculatorInputRequest;

class BasCalculatorRequest extends CalculatorInputRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'string',
                'nullable',
                'max:100',
            ],
            'description' => [
                'string',
                'nullable',
                'max:200',
            ],
            'fiscalQuarters' => [
                'required',
                'array',
                'min:1',
                'max:4',
            ],
            'fiscalQuarters.*.endDate' => [
                'required',
                'date_format:Y-m-d',
            ],
            'fiscalQuarters.*.totalSalesExGst' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000000',
            ],
            'fiscalQuarters.*.gstOnSales' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000000',
            ],
            'fiscalQuarters.*.totalPurchasesExGst' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000000',
            ],
            'fiscalQuarters.*.gstOnPurchases' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000000',
            ],
            'fiscalQuarters.*.adjustments' => [
                'required',
                'numeric',
                'min:-10000000000',
                'max:10000000000',
            ],
            'fiscalQuarters.*.salariesAndWages' => [
                'required',
                'numeric',
                'min:0',
                'max:10000000000',
            ],
        ];
    }
}
