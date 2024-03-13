<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Requests;

use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\State;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddPersonToRoleTreeRequest extends FormRequest
{
    public function rules()
    {
        return [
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
            'partKindId' => [
                'required',
                new AcceptedEnum(Kinds\Part::class),
            ],
            'personalDetails.firstName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.lastName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.middleName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'personalDetails.phone' => [
                'nullable',
                new AustralianPhone,
            ],
            'personalDetails.address.streetNumber' => [
                'nullable',
                'string',
            ],
            'personalDetails.address.streetName' => [
                'nullable',
                'string',
            ],
            'personalDetails.address.streetType' => [
                'nullable',
                'string',
            ],
            'personalDetails.address.suburb' => [
                'nullable',
                'string',
            ],
            'personalDetails.address.postcode' => [
                'nullable',
                'string',
                'size:4',
            ],
            'personalDetails.address.state' => [
                'nullable',
                new AcceptedEnum(State::class),
            ],
        ];
    }
}
