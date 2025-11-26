<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Enums\CommercialLending\AnzsicDescription;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateBusinessDetailsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            ...Ruleset::address('address.'),
            'abn' => [
                'nullable',
                'string',
                'size:11',
            ],
            'abnRegistrationDate' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'gstRegistrationDate' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'anzsicCode' => [
                'nullable',
                new Enum(AnzsicDescription::class),
            ],
        ];
    }
}
