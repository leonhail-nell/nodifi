<?php

namespace App\Http\Requests\Pages;

use Illuminate\Foundation\Http\FormRequest;

class GlassGuidePageRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'year' => [
                'integer',
                'digits:4',
                'sometimes',
            ],
            'manufacturer' => [
                'string',
                'sometimes',
            ],
            'model' => [
                'string',
                'sometimes',
            ],
            'variant' => [
                'string',
                'sometimes',
            ],
            'nvic' => [
                'string',
                'sometimes',
            ],
            'actualkm' => [
                'integer',
                'sometimes',
            ],
            'averagekm' => [
                'integer',
                'sometimes',
            ],
        ];
    }
}
