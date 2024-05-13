<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Requests;

use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class StatementOfPositionRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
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
            'cash' => [
                'array',
            ],
            'cash.*.asset.description' => [
                'nullable',
                'string',
            ],
            'cash.*.asset.amount' => [
                'nullable',
                'numeric',
            ],
            'cash.*.liability.description' => [
                'nullable',
                'string',
            ],
            'cash.*.liability.amount' => [
                'nullable',
                'numeric',
            ],
            'property' => [
                'array',
            ],
            'property.*.asset.description' => [
                'nullable',
                'string',
            ],
            'property.*.asset.amount' => [
                'nullable',
                'numeric',
            ],
            'property.*.liability.description' => [
                'nullable',
                'string',
            ],
            'property.*.liability.amount' => [
                'nullable',
                'numeric',
            ],
            'investment' => [
                'array',
            ],
            'investment.*.asset.description' => [
                'nullable',
                'string',
            ],
            'investment.*.asset.amount' => [
                'nullable',
                'numeric',
            ],
            'investment.*.liability.description' => [
                'nullable',
                'string',
            ],
            'investment.*.liability.amount' => [
                'nullable',
                'numeric',
            ],
            'vehicle' => [
                'array',
            ],
            'vehicle.*.asset.description' => [
                'nullable',
                'string',
            ],
            'vehicle.*.asset.amount' => [
                'nullable',
                'numeric',
            ],
            'vehicle.*.liability.description' => [
                'nullable',
                'string',
            ],
            'vehicle.*.liability.amount' => [
                'nullable',
                'numeric',
            ],
            'business' => [
                'array',
            ],
            'business.*.asset.description' => [
                'nullable',
                'string',
            ],
            'business.*.asset.amount' => [
                'nullable',
                'numeric',
            ],
            'business.*.liability.description' => [
                'nullable',
                'string',
            ],
            'business.*.liability.amount' => [
                'nullable',
                'numeric',
            ],
            'other' => [
                'array',
            ],
            'other.*.asset.description' => [
                'nullable',
                'string',
            ],
            'other.*.asset.amount' => [
                'nullable',
                'numeric',
            ],
            'other.*.liability.description' => [
                'nullable',
                'string',
            ],
            'other.*.liability.amount' => [
                'nullable',
                'numeric',
            ],
        ];
    }
}
