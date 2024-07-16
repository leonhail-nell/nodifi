<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Requests;

use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveAssetRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'kind' => [
                'required',
                new AcceptedEnum(Kinds\Asset::class),
            ],
            'value' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'financialInstitution' => [
                'nullable',
                new AcceptedEnum(FinancialInstitution::class),
            ],
            'otherInstitution' => [
                'nullable',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'assignedTo' => [
                'required',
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
}
