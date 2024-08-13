<?php

namespace App\Http\Requests\Api\Auth;

use App\Rules\NodifiCloudDomain;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ForgotPasswordRequest extends FormRequest
{
    /**
     * Always authorise, given that this is encapsulated in API auth middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data.attributes.email' => [
                'required',
                'email',
                Rule::exists(User::class, 'email')->where('active', 1),
            ],
            'data.attributes.reset-url' => [
                'sometimes',
                'url',
                new NodifiCloudDomain(),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'data.attributes.email' => 'email',
            'data.attributes.reset-url' => 'reset-url',
        ];
    }
}
