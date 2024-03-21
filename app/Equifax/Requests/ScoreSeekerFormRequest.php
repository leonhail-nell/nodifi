<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\CountryCode;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\Gender;
use App\Equifax\Enums\InterfaceScoreCard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class ScoreSeekerFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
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
            ],
            'currentAddress.countryCode' => [
                'required',
                new Enum(CountryCode::class),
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
                'nullable',
                'string',
            ],
            'previousAddress.countryCode' => [
                'sometimes',
                new Enum(CountryCode::class),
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
                'date:Y-m-d',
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
            ],
            'accountTypeCode' => [
                Rule::requiredIf($this->input('reportType') === ScoreSeekerReportType::WhatIf->value),
                Rule::when(($this->input('permissionType') === PermissionType::CommercialConsumer->value),
                    [Rule::enum(CommercialAccountTypeCode::class)],
                    [Rule::enum(ConsumerAccountTypeCode::class)]
                ),
            ],
            'userId' => [
                'required',
                'string',
            ],
            'username' => [
                'required',
                'string',
            ],
        ];
    }
}
