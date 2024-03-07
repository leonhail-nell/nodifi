<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\State;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAddressRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'address.streetNumber' => [
                'nullable',
                'string',
            ],
            'address.steetName' => [
                'nullable',
                'string',
            ],
            'address.streetType' => [
                'nullable',
                'string',
            ],
            'address.suburb' => [
                'nullable',
                'string',
            ],
            'address.postcode' => [
                'nullable',
                'string',
                'size:4',
            ],
            'address.state' => [
                'nullable',
                new AcceptedEnum(State::class),
            ],
            'address.country' => [
                'nullable',
                new AcceptedEnum(Country::class),
            ],
            'assetDetails.assetValue' => [
                'nullable',
                'numeric',
            ],
            'expenseDetails.paymentAmount' => [
                'nullable',
                'numeric',
            ],
            'expenseDetails.paymentFrequency' => [
                'nullable',
                new AcceptedEnum(Frequency::class),
            ],
            'liabilityDetails.financialInstitution' => [
                'nullable',
                new AcceptedEnum(FinancialInstitution::class),
            ],
            'liabilityDetails.otherInstitution' => [
                'nullable',
                'string',
            ],
            'liabilityDetails.amountOwing' => [
                'nullable',
                'numeric',
            ],
            'liabilityDetails.amountFinanced' => [
                'nullable',
                'numeric',
            ],
            'type' => [
                'nullable',
                new AcceptedEnum(OccupancySituation::class),
            ],
            'situation' => [
                'nullable',
                new AcceptedEnum(ResidentialSituation::class),
            ],
            'startDate' => [
                'nullable',
                'date_format:Y-m-d',
            ],
            'endDate' => [
                'nullable',
                'date_format:Y-m-d',
            ],
        ];
    }
}
