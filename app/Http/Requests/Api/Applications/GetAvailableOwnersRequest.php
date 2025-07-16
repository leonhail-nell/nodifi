<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Applications;

use Illuminate\Foundation\Http\FormRequest;

final class GetAvailableOwnersRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'filter' => [
                'sometimes',
                'string',
            ],
        ];
    }
}
