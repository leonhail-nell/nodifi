<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Requests;

use App\Models\Application\Business;
use App\Nodifi\BrokerBible\Enums\Industry;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\State;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;

class AddBusinessToRoleTreeRequest extends FormRequest
{
    public function rules()
    {
        $today = Date::today();

        return [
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
            'partKindId' => [
                'required',
                new AcceptedEnum(Kinds\Part::class),
            ],
            'kindId' => [
                'nullable',
                new AcceptedEnum(Kinds\Business::class),
            ],
            'abn' => [
                'nullable',
                'string',
                'max:255',
            ],
            'acn' => [
                'nullable',
                'string',
                'max:255',
            ],
            'legalEntityName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'businessName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'industry' => [
                'nullable',
                new AcceptedEnum(Industry::class),
            ],
            'website' => [
                'nullable',
                'string',
                'max:255',
            ],
            'abnRegistrationDate' => [
                'nullable',
                'date',
                'before:'.$today->format('Y-m-d'),
            ],
            'gstRegistrationDate' => [
                'nullable',
                'date',
                'before:'.$today->format('Y-m-d'),
            ],
            'notes' => [
                'nullable',
                'string',
            ],
            'address.streetNumber' => [
                'nullable',
                'string',
            ],
            'address.streetName' => [
                'nullable',
                'string',
            ],
            'address.streetType' => [
                'nullable',
                'string',
            ],
            'address.suburb' => [
                'nullable',
                'string',
            ],
            'address.postcode' => [
                'nullable',
                'string',
                'size:4',
            ],
            'address.state' => [
                'nullable',
                new AcceptedEnum(State::class),
            ],
        ];
    }
}
