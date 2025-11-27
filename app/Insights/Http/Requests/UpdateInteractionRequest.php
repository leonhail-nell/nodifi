<?php

declare(strict_types=1);

namespace App\Insights\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateInteractionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'pinned' => [
                'sometimes',
                'boolean',
            ],
            'title' => [
                'sometimes',
                'string',
                'nullable',
            ],
        ];
    }
}
