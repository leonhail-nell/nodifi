<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Settings;

use App\Rules\ValidHex;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGroupThemeRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasPermission('create', 'applications', ['group', 'all']) ||
            $this->user()->groups()->where('id', $this->group)->exists();
    }

    public function rules()
    {
        return [
            'primary_colour' => [
                'string',
                'nullable',
                new ValidHex,
            ],
            'secondary_colour' => [
                'string',
                'nullable',
                new ValidHex,
            ],
            'tertiary_colour' => [
                'string',
                'nullable',
                new ValidHex,
            ],
        ];
    }
}
