<?php

declare(strict_types=1);

namespace App\Calculators\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BasCalculatorRequest extends FormRequest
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
                'max:100',
            ],
            'description' => [
                'string',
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
            'fiscalQuarters.*.totalSales' => [
                'required',
                'decimal:2',
                'min:0',
                'max:10000000',
            ],
            'fiscalQuarters.*.totalSalesIncludesGst' => [
                'required',
                'boolean',
            ],
            'fiscalQuarters.*.totalPurchases' => [
                'required',
                'decimal:2',
                'min:0',
                'max:10000000',
            ],
            'fiscalQuarters.*.totalPurchasesIncludesGst' => [
                'required',
                'boolean',
            ],
            'fiscalQuarters.*.adjustments' => [
                'required',
                'decimal:2',
                'min:0',
                'max:10000000',
            ],
            'fiscalQuarters.*.salariesAndWages' => [
                'required',
                'decimal:2',
                'min:0',
                'max:10000000',
            ],
        ];
    }

}
