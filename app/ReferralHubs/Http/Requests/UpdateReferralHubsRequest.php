<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Requests;

use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;

class UpdateReferralHubsRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiParameters;

    public function rules()
    {
        return [
            'description' => [
                'nullable',
                'string',
                'max:350',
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
