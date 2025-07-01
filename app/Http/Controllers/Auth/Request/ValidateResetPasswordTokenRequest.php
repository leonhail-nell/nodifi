<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth\Request;

use Illuminate\Foundation\Http\FormRequest;

class ValidateResetPasswordTokenRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
            ],
            'token' => [
                'required',
                'string',
            ],
        ];
    }
}
