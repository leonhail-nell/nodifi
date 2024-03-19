<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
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
            ...Ruleset::address('address.'),
            ...Ruleset::occupancy(),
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
        ];
    }
}
