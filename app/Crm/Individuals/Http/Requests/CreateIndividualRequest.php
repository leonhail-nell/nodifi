<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;

class CreateIndividualRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'firstName' => [
                'required',
                'string',
            ],
            'middleName' => [
                'nullable',
                'string',
            ],
            'lastName' => [
                'required',
                'string',
            ],
            'preferredName' => [
                'nullable',
                'string',
            ],
            'phone' => [
                'nullable',
                new AustralianPhone(),
            ],
            'email' => [
                'nullable',
                'email',
            ],
            'duplicatesChecked' => [
                'sometimes',
                'bool',
            ],
            'isSoleTrader' => [
                'sometimes',
                'bool',
            ],
        ];
    }
}
