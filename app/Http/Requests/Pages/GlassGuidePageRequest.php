<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages;

use Illuminate\Foundation\Http\FormRequest;

class GlassGuidePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'year' => [
                'integer',
                'digits:4',
                'sometimes',
            ],
            'manufacturer' => [
                'string',
                'size:3',
                'sometimes',
            ],
            'model' => [
                'string',
                'size:3',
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
