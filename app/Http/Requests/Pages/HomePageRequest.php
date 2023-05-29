<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages;

use Illuminate\Foundation\Http\FormRequest;

class HomePageRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'unit' => [
                'string',
                'sometimes',
            ],
            'interval' => [
                'integer',
                'sometimes',
            ],
        ];
    }
}
