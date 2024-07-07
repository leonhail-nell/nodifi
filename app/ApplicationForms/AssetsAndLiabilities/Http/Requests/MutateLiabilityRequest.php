<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Requests;

use App\ApplicationForms\AssetsAndLiabilities\Data\Forms\LiabilityFormData;
use App\ApplicationForms\AssetsAndLiabilities\LiabilityKindsMap;
use App\ApplicationForms\Rules\HasKinds;
use App\ApplicationForms\Rules\LiabilityWithoutAsset;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MutateLiabilityRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'kind' => [
                'present',
                'required',
                Rule::in([
                    ...LiabilityKindsMap::otherLoans(),
                    ...LiabilityKindsMap::otherLiabilities(),
                ]),
            ],
            'description' => [
                'present',
                'nullable',
                'string',
                'max:255',
            ],
            'amountOwing' => [
                'present',
                'min:0',
                'nullable',
                'numeric',
            ],
            'amountFinanced' => [
                'present',
                'min:0',
                'nullable',
                'numeric',
            ],
            'creditLimit' => [
                'present',
                'nullable',
                'numeric',
            ],
            'financialInstitution' => [
                'present',
                'nullable',
                new AcceptedEnum(FinancialInstitution::class),
            ],
            'otherInstitution' => [
                'present',
                'nullable',
                'string',
                'max:255',
            ],
            'toBePaidOut' => [
                'present',
                'nullable',
                'boolean',
            ],
            'paymentAmount' => [
                'present',
                'min:0',
                'nullable',
                'numeric',
            ],
            'paymentFrequency' => [
                'present',
                'nullable',
                new AcceptedEnum(Frequency::class),
            ],
            'assignedTo' => [
                'present',
                'array',
                'min:1',
                'max:2',
            ],
            'assignedTo.*' => [
                'string',
                Rule::exists(Person::class, 'id')->where('application_id', $this->route('application')?->id),
            ],
        ];
    }

    public function asDto(): LiabilityFormData
    {
        return LiabilityFormData::fromRequest($this);
    }

    protected function passedValidation()
    {
        Validator::validate($this->route()->parameters() ?: [], [
            'liability' => [
                'sometimes',
                new LiabilityWithoutAsset,
                new HasKinds([
                    ...LiabilityKindsMap::otherLoans(),
                    ...LiabilityKindsMap::otherLiabilities(),
                ]),
            ],
        ]);
    }
}
