<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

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
            'currentAddress.unitNumber' => [
                'nullable',
                'string',
                'max:255',
            ],
            'currentAddress.streetNumber' => [
                'required',
                'string',
                'max:255',
            ],
            'currentAddress.streetName' => [
                'required',
                'string',
                'max:255',
            ],
            'currentAddress.streetType' => [
                'required',
                new Enum(StreetType::class),
            ],
            'currentAddress.suburb' => [
                'required',
                'string',
                'max:255',
            ],
            'currentAddress.state' => [
                'required',
                new Enum(State::class),
            ],
            'currentAddress.postcode' => [
                'required',
                'string',
                'max:4',
            ],
            'currentAddress.countryCode' => [
                'required',
                new Enum(CountryCodeType::class),
            ],
            'currentAddress.type' => [
                'required',
                new Enum(AddressType::class),
            ],
            'previousAddress' => [
                'sometimes',
                'array',
            ],
            'previousAddress.unitNumber' => [
                'sometimes',
                'nullable',
                'string',
            ],
            'previousAddress.streetNumber' => [
                'sometimes',
                'string',
                'max:255',
            ],
            'previousAddress.streetName' => [
                'sometimes',
                'string',
                'max:255',
            ],
            'previousAddress.streetType' => [
                'sometimes',
                new Enum(StreetType::class),
            ],
            'previousAddress.suburb' => [
                'sometimes',
                'string',
                'max:255',
            ],
            'previousAddress.state' => [
                'sometimes',
                new Enum(State::class),
            ],
            'previousAddress.postcode' => [
                'sometimes',
                'string',
                'max:4',
            ],
            'previousAddress.countryCode' => [
                'sometimes',
                new Enum(CountryCodeType::class),
            ],
            'previousAddress.type' => [
                'sometimes',
                new Enum(AddressType::class),
            ],
            'driversLicenceNumber' => [
                'required',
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
                'required',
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

    protected function passedValidation()
    {
        $this->merge([
            'fullCurrentAddress' => (string) FullAddress::from($this),
        ]);
    }
}
