<?php

declare(strict_types=1);

namespace App\Calculators\WALE\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WaleCalculatorRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => [
                'nullable',
                'string',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'leases' => [
                'array',
                'nullable',
            ],
            'leases.*.address' => [
                'nullable',
                'string',
            ],
            'leases.*.lettableArea' => [
                'nullable',
                'integer',
                'numeric',
            ],
            'leases.*.annualRent' => [
                'nullable',
                'numeric',
            ],
            'leases.*.remainingTerm' => [
                'nullable',
                'numeric',
            ],
        ];
    }
}
