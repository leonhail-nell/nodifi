<?php

declare(strict_types=1);

namespace App\Crm\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateScratchpadRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'content' => [
                'present',
                'nullable',
                'string',
                'max:50000',
            ],
        ];
    }
}
