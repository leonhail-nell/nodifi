<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Models\Application\Occupancy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CopyAddressRequest extends FormRequest
{
    public function rules()
    {
        return [
            ...Ruleset::occupancy(),
            'addressId' => [
                'required',
                Rule::exists(Occupancy::class, 'id'),
            ],
        ];
    }
}
