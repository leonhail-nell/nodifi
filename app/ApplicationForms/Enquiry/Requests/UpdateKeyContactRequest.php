<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Models\Application\Person;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKeyContactRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return
            Ruleset::personWithAddress('personalDetails.')
            + [
                'selectExisting' => [
                    'required',
                    'boolean',
                ],
                'personId' => [
                    'required_if:selectExisting,true',
                    Rule::when($this->selectExisting, [
                        Rule::exists(Person::class, 'id'),
                    ]),
                ],
                'role' => [
                    'nullable',
                    'string',
                    'max:255',
                ],
            ];
    }
}
