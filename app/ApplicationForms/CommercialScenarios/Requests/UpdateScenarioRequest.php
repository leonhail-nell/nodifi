<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests;

use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Application\Business;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\BelongsToApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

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
            'debtServicingMethod' => [
                'nullable',
                new Enum(DebtServicingMethod::class),
            ],
            'debtServicingBusinesses' => [
                'nullable',
                'array',
            ],
            'debtServicingBusinesses.*' => [
                'string',
                Rule::exists(Business::class, 'id'),
                new BelongsToApplication(
                    Business::class,
                    $this->route('application')
                ),
            ],
        ];
    }
}
