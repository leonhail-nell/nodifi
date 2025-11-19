<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;

class GetDuplicatesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'firstName' => [
                'required',
                'string',
            ],
            'lastName' => [
                'required',
                'string',
            ],
            'phone' => [
                'nullable',
                new AustralianPhone(),
            ],
            'email' => [
                'nullable',
                'email',
            ],
        ];
    }
}
