<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages;

use Illuminate\Foundation\Http\FormRequest;

class HomePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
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
