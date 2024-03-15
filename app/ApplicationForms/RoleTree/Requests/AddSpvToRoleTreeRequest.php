<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddSpvToRoleTreeRequest extends FormRequest
{
    public function rules()
    {
        return [
            ...Ruleset::business(),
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
            'purpose' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}
