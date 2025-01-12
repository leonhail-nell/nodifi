<?php

declare(strict_types=1);

namespace App\Google\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AutocompleteRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'addressFragment' => [
                'string',
                'required',
            ],
        ];
    }
}
