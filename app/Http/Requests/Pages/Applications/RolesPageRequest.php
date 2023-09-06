<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Applications;

use Illuminate\Foundation\Http\FormRequest;

class RolesPageRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'selected' => [
                'type' => [
                    'sometimes',
                    'string',
                ],
                'id' => [
                    'sometimes',
                    'string',
                ],
            ],
        ];
    }
}
