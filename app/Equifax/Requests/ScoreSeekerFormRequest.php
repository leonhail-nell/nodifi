<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Data\FullAddress;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\Gender;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\State;
use App\Equifax\Enums\StreetType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class ScoreSeekerFormRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'familyName' => [
                'required',
                'string',
                'max:100',
            ],
            'firstGivenName' => [
                'required',
                'string',
                'max:100',
            ],
            'otherGivenName' => [
                'string',
                'nullable',
                'max:100',
            ],
            'currentAddress' => [
                'required',
                'array',
            ],
            ...Ruleset::address('currentAddress.'),
            'currentAddress.unitNumber' => [
                'nullable',
                'string',
                'max:255',
            ],
            'currentAddress.streetType' => [
                'nullable',
                Rule::enum(StreetType::class),
            ],
            'currentAddress.state' => [
                'required',
                Rule::enum(State::class),
            ],
            'currentAddress.countryCode' => [
                'required',
                Rule::enum(CountryCodeType::class),
            ],
            'currentAddress.type' => [
                'required',
                Rule::enum(AddressType::class),
            ],
            'previousAddress' => [
                'sometimes',
                'array',
            ],
            ...Ruleset::address('previousAddress.'),
            'previousAddress.unitNumber' => [
                'nullable',
                'string',
                'max:255',
            ],
            'previousAddress.streetType' => [
                'sometimes',
                'nullable',
                Rule::enum(StreetType::class),
            ],
            'previousAddress.state' => [
                'sometimes',
                Rule::enum(State::class),
            ],
            'previousAddress.countryCode' => [
                'sometimes',
                Rule::enum(CountryCodeType::class),
            ],
            'previousAddress.type' => [
                'sometimes',
                Rule::enum(AddressType::class),
            ],
            'driversLicenceNumber' => [
                'nullable',
                'string',
                'max:50',
            ],
            'gender' => [
                'required',
                new Enum(Gender::class),
            ],
            'dateOfBirth' => [
                'required',
                'string',
                'date_format:Y-m-d',
            ],
            'employerName' => [
                'nullable',
                'string',
                'max:100',
            ],
            'permissionType' => [
                'required',
                new Enum(PermissionType::class),
            ],
            'scorecardId' => [
                'required',
                'array',
                'between:1,3',
            ],
            'scorecardId.*' => [
                new Enum(InterfaceScoreCard::class),
            ],
            'reportType' => [
                'required',
                new Enum(ScoreSeekerReportType::class),
            ],
            'fileNumber' => [
                'nullable',
                'string',
            ],
            'enquiryAmount' => [
                Rule::requiredIf($this->input('reportType') === ScoreSeekerReportType::WhatIf->value),
                'string',
                'nullable',
            ],
            'accountTypeCode' => [
                Rule::requiredIf($this->input('reportType') === ScoreSeekerReportType::WhatIf->value),
                Rule::when(($this->input('permissionType') === PermissionType::CommercialConsumer->value),
                    [Rule::enum(CommercialAccountTypeCode::class)],
                    [Rule::enum(ConsumerAccountTypeCode::class)]
                ),
            ],
        ];
    }

    public function description(): string
    {
        return vsprintf('%s %s%s', [
            $this->firstGivenName,
            $this->familyName,
            filled($this->currentAddress) ? sprintf(' - %s', (string) FullAddress::from($this->currentAddress ?? [])) : null,
        ]);
    }
}
