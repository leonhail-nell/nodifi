<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePrimaryBorrowerRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            ...Ruleset::business(),
            'entityType' => [
                new AcceptedEnum(Kinds\Business::class),
            ],
            'selectExisting' => [
                'required',
                'boolean',
            ],
            'businessId' => [
                'required_if:selectExisting,true',
                Rule::when($this->selectExisting, [
                    Rule::exists(Business::class, 'id'),
                ]),
            ],
            'kindId' => [
                'nullable',
                new AcceptedEnum(Kinds\Business::class),
            ],
        ];
    }
}
