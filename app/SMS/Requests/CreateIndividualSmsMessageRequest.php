<?php

declare(strict_types=1);

namespace App\SMS\Requests;

use App\Rules\MobilePhone;
use Illuminate\Foundation\Http\FormRequest;

final class CreateIndividualSmsMessageRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'recipientId' => [
                'required_without:mobileNumber',
                'nullable',
                'string',
            ],
            'mobileNumber' => [
                'required_without:recipientId',
                'nullable',
                'string',
                new MobilePhone(),
            ],
            'message' => [
                'required',
                'string',
                'max:700',
            ],
        ];
    }
}
