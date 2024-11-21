<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddIndividualEntityToRoleTreeRequest extends FormRequest
{
    public function rules()
    {
        return [
            ...Ruleset::personWithAddress('personalDetails.'),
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
            'purpose' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}
