<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Requests;

use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;

class UpdateReferralHubsRequest extends FormRequest
{
    public function rules()
    {
        return [
            'description' => [
                'nullable',
                'string',
                'max:320',
            ],
            'phone' => [
                'nullable',
                new AustralianPhone(),
            ],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
            ],
        ];
    }
}
