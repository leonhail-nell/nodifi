<?php

declare(strict_types=1);

namespace App\SMS\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CreateIndividualSmsMessageRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'message' => [
                'required',
                'string',
                'max:700',
            ],
        ];
    }
}
