<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Data\Requests;

use App\Nodifi\Enum\Values\State;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKeyContactRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'personalDetails.firstName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.lastName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.middleName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'personalDetails.phone' => [
                'nullable',
                new AustralianPhone,
            ],
            'personalDetails.address.streetNumber' => [
                'nullable',
                'string',
            ],
            'personalDetails.address.streetName' => [
                'nullable',
                'string',
            ],
            'personalDetails.address.streetType' => [
                'nullable',
                'string',
            ],
            'personalDetails.address.suburb' => [
                'nullable',
                'string',
            ],
            'personalDetails.address.postcode' => [
                'nullable',
                'string',
                'size:4',
            ],
            'personalDetails.address.state' => [
                'nullable',
                new AcceptedEnum(State::class),
            ],
            'role' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}
