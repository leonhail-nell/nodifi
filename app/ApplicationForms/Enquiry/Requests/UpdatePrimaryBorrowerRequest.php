<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Requests;

use App\Enums\CommercialLending\AnzsicDescription;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Values\State;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rules\Enum;

class UpdatePrimaryBorrowerRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        $today = Date::today();

        return [
            'entityType' => [
                new AcceptedEnum(BusinessKind::class),
            ],
            'industry' => [
                'nullable',
                new Enum(AnzsicDescription::class),
            ],
            'abn' => [
                'nullable',
                'string',
                'size:11',
            ],
            'acn' => [
                'nullable',
                'string',
                'size:9',
            ],
            'legalEntityName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'businessName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'website' => [
                'nullable',
                'string',
                'max:255',
            ],
            'abnRegistrationDate' => [
                'nullable',
                'date',
                'before:'.$today->format('Y-m-d'),
            ],
            'gstRegistrationDate' => [
                'nullable',
                'date',
                'before:'.$today->format('Y-m-d'),
            ],
            'businessNotes' => [
                'nullable',
                'string',
            ],
            'address.id' => [
                'nullable',
                'string',
                'max:255',
            ],
            'address.streetNumber' => [
                'nullable',
                'string',
                'max:255',
            ],
            'address.streetName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'address.streetType' => [
                'nullable',
                'string',
                'max:255',
            ],
            'address.postcode' => [
                'nullable',
                'string',
                'size:4',
            ],
            'address.suburb' => [
                'nullable',
                'string',
                'max:255',
            ],
            'address.state' => [
                'nullable',
                new AcceptedEnum(State::class),
            ],
        ];
    }
}
