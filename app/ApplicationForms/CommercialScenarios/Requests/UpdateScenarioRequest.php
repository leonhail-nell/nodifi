<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests;

use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class UpdateScenarioRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'securityComments' => [
                'nullable',
                'string',
            ],
            'proposedCreditConditions' => [
                'nullable',
                'string',
            ],
            'proposedPricing' => [
                'nullable',
                'string',
            ],
            'recommendations' => [
                'nullable',
                'string',
            ],
        ];
    }
}
