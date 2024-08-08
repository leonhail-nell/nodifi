<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Requests;

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReferralSettingsRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiParameters;

    public function rules()
    {
        return [
            'available' => [
                'sometimes',
                'boolean',
            ],
            'rates' => [
                'sometimes',
                'nullable',
                'array',
            ],
            'rates.*' => Rule::forEach(function (?array $value) {
                $requiredFlatFee = Rule::requiredIf($value['feeType'] === ReferralHubFeeType::FlatFee->value);
                $requiredPercentage = Rule::requiredIf($value['feeType'] === ReferralHubFeeType::Percentage->value);

                return [
                    'loanType' => [
                        'required',
                        Rule::enum(ReferralHubLoanType::class),
                    ],
                    'feeType' => [
                        'required',
                        Rule::enum(ReferralHubFeeType::class),
                    ],
                    'fees' => [
                        'required',
                        'array',
                    ],
                    'fees.*.minimumNaf' => [
                        $requiredFlatFee,
                        'numeric',
                        'min:0',
                        'max:10000000000',
                    ],
                    'fees.*.maximumNaf' => [
                        'sometimes',
                        'nullable',
                        'numeric',
                        'min:0',
                        'max:10000000000',
                    ],
                    'fees.*.feePaid' => [
                        $requiredFlatFee,
                        'numeric',
                        'min:0',
                        'max:10000000000',
                    ],
                    'fees.*.amount' => [
                        $requiredPercentage,
                        'numeric',
                        'min:0',
                        'max:10000000000',
                    ],
                    'fees.*.maximum' => [
                        'sometimes',
                        'nullable',
                        'numeric',
                        'min:0',
                        'max:10000000000',
                    ],
                ];
            }),
        ];
    }
}
