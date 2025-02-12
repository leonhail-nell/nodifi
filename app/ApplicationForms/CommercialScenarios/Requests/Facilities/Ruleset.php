<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests\Facilities;

use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\RepaymentType;
use Illuminate\Validation\Rule;

final readonly class Ruleset
{
    public static function proposed(?FacilityType $facilityType): array
    {
        return [
            'proposed' => [
                Rule::requiredIf(in_array($facilityType, [
                    FacilityType::ExistingToBeUpdated,
                    FacilityType::New,
                ])),
                Rule::excludeIf(in_array($facilityType, [
                    FacilityType::Existing,
                    FacilityType::ExistingToBePaidOut,
                ])),
                'array',
            ],
            'proposed.amountFinanced' => [
                'required',
                'numeric',
                'min:0',
            ],
            'proposed.term' => [
                'required',
                'integer',
                'min:0',
            ],
            'proposed.repaymentType' => [
                'required',
                Rule::enum(RepaymentType::class),
            ],
            'proposed.interestRate' => [
                'required',
                'numeric',
                'min:0',
            ],
            'proposed.interestRateBuffer' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }

    public static function existing(?FacilityType $facilityType): array
    {
        return [
            'existing' => [
                Rule::requiredIf($facilityType?->hasExistingFinancials() ?: false),
                Rule::excludeIf(! $facilityType?->hasExistingFinancials() ?: false),
                'array',
            ],
            'existing.amountFinanced' => [
                'required',
                'numeric',
                'min:0',
            ],
            'existing.term' => [
                'required',
                'integer',
                'min:0',
            ],
            'existing.repaymentType' => [
                'required',
                Rule::enum(RepaymentType::class),
            ],
            'existing.interestRate' => [
                'required',
                'numeric',
                'min:0',
            ],
            'existing.interestRateBuffer' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }
}
