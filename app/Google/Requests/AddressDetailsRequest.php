<?php

declare(strict_types=1);

namespace App\Google\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddressDetailsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'placeId' => [
                'string',
                'required',
            ],
        ];
    }
}
