<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Nodifi\Enum\Kinds\Reference;
use App\Nodifi\Enum\Values\Relationship;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\RequiredIf;

class UpdateReferenceRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            ...Ruleset::address('address.'),
            'kindId' => [
                'required',
                new AcceptedEnum(Reference::class),
            ],
            'relationship' => [
                'nullable',
                new RequiredIf(in_array($this->input('kindId'), [
                    Reference::landlord()->value,
                    Reference::personal()->value,
                    Reference::business()->value,
                ])),
                new AcceptedEnum(Relationship::class),
            ],
            'businessName' => [
                'nullable',
                'string',
                'max:128',
            ],
            'name' => [
                'nullable',
                'string',
                'max:128',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:255',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
        ];
    }
}
