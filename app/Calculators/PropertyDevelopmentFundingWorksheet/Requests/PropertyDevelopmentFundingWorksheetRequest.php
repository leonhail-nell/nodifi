<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Requests;

use App\Models\Application\Business;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PropertyDevelopmentFundingWorksheetRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'businessId' => [
                'nullable',
                Rule::exists(Business::class, 'id'),
                'required_if:calculatorName,null',
            ],
            'calculatorName' => [
                'nullable',
                'string',
                'required_if:businessId,null',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'address' => [
                'nullable',
                'string',
            ],
            'properties' => [
                'required',
                'array',
            ],
            'properties.*.typeOfProperty' => [
                'required',
                'string',
            ],
            'properties.*.units' => [
                'required',
                'integer',
            ],
            'properties.*.unitValue' => [
                'required',
                'numeric',
            ],
            'developmentCosts.acquisition.*.contributions' => [
                'required',
                'numeric',
            ],
            'developmentCosts.acquisition.*.totalCost' => [
                'required',
                'numeric',
            ],
            'developmentCosts.development.*.contributions' => [
                'required',
                'numeric',
            ],
            'developmentCosts.development.*.totalCost' => [
                'required',
                'numeric',
            ],
        ];
    }
}
