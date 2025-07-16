<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class GetAccessibleUsersRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'filter' => [
                'nullable',
                'sometimes',
                'string',
            ],
            'groupId' => [
                'sometimes',
                'string',
            ],
            'canOwnApplications' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}
