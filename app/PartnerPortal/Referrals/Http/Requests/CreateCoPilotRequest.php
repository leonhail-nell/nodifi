<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Requests;

use App\Enums\Applications\ProductType;
use App\Nodifi\Enum\ApplicantType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CreateCoPilotRequest extends FormRequest
{
    public function rules()
    {
        return [
            'applicantType' => [
                'required',
                Rule::in([
                    ApplicantType::person()->value,
                    ApplicantType::business()->value,
                ]),
            ],
            'productType' => [
                'required',
                Rule::in([
                    ProductType::ChattelMortgageSSA->value,
                    ProductType::BusinessFunding->value,
                ]),
            ],
            'firstName' => [
                'requiredIf:applicantType,'.ApplicantType::person()->value,
                'string',
                'nullable',
                'max:255',
            ],
            'lastName' => [
                'requiredIf:applicantType,'.ApplicantType::person()->value,
                'string',
                'nullable',
                'max:255',
            ],
            'legalEntityName' => [
                'requiredIf:applicantType,'.ApplicantType::business()->value,
                'string',
                'nullable',
                'max:255',
            ],
        ];
    }
}
