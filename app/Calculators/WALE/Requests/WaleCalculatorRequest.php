<?php

declare(strict_types=1);

namespace App\Calculators\WALE\Requests;

use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class WaleCalculatorRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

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
