<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth\Request;

use Illuminate\Foundation\Http\FormRequest;

class AccountSetupRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
            ],
            'password' => [
                'required',
            ],
            'password_confirmation' => [
                'required',
            ],
            'token' => [
                'required',
                'string',
            ],
            'termsOfUse' => [
                'required',
                'accepted',
            ],
        ];
    }
}
