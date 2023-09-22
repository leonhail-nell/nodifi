<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Applications;

use Illuminate\Foundation\Http\FormRequest;

class WithdrawApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'message' => [
                'required',
                'string',
            ],
        ];
    }
}
