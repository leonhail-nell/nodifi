<?php

declare(strict_types=1);

namespace App\ApplicationForms\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class GetAvailableContactsRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'firstName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'lastName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'middleName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'email' => [
                'nullable',
                'string',
                'max:255',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}
