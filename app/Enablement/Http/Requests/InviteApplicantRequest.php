<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InviteApplicantRequest extends FormRequest
{
    public function rules()
    {
        return [
            'email' => [
                'required',
                'email',
                'max:255',
            ],
        ];
    }
}
