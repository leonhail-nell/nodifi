<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateIndividualIntroducerRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'introducerSupport' => [
                'required',
                'boolean',
            ],
            'introducer' => [
                'required',
                'boolean',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'phone' => [
                'nullable',
                'string',
                new AustralianPhone(),
            ],
        ];
    }
}
