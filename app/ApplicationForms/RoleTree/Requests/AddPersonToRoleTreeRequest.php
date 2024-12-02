<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddPersonToRoleTreeRequest extends FormRequest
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
            'partKindId' => [
                'required',
                new AcceptedEnum(Kinds\Part::class),
            ],
        ];
    }

    public function hasAddress(): bool
    {
        return $this->filled('personalDetails.address.streetNumber')
            || $this->filled('personalDetails.address.streetName')
            || $this->filled('personalDetails.address.streetType')
            || $this->filled('personalDetails.address.suburb')
            || $this->filled('personalDetails.address.postcode')
            || $this->filled('personalDetails.address.state');
    }
}
