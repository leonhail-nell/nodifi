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
            'applicationType' => [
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
        ];
    }
}
