<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Settings;

use App\Rules\ValidHex;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGroupThemeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'primary_colour' => [
                'string',
                'nullable',
                new ValidHex(),
            ],
            'secondary_colour' => [
                'string',
                'nullable',
                new ValidHex(),
            ],
            'tertiary_colour' => [
                'string',
                'nullable',
                new ValidHex(),
            ],
            'sidebar_colour' => [
                'string',
                'nullable',
                new ValidHex(),
            ],
            'sidebar_text_colour' => [
                'string',
                'nullable',
                new ValidHex(),
            ],
        ];
    }
}
