<?php

namespace App\Http\Requests\Api\Auth;

use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ForgotPasswordRequest extends FormRequest
{
    /**
     * Always authorise, given that this is encapsulated in API auth middleware.
     */
    public function authorize()
    {
        return true;
    }

    public function rules()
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
                function ($attribute, $value, $fail) {
                    $host = parse_url($value, PHP_URL_HOST);

                    if (! Str::is($host, getNodifiCloudDomain())) {
                        $fail("The specified {$attribute} is invalid");
                    }
                },
            ],
        ];
    }

    public function attributes()
    {
        return [
            'data.attributes.email' => 'email',
            'data.attributes.reset-url' => 'reset-url',
        ];
    }
}
