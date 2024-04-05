<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Data\FullAddress;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Equifax\Enums\Gender;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\State;
use App\Equifax\Enums\StreetType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EquifaxApplyFormRequest extends FormRequest implements HasOpenApiSchema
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
                'nullable',
                'string',
                'max:100',
            ],
            'currentAddress' => [
                'sometimes',
                'array',
            ],
            ...Ruleset::address('currentAddress.'),
            'currentAddress.streetName' => [
                'required',
                'nullable',
                'string',
                'max:255',
            ],
            'currentAddress.streetType' => [
                'sometimes',
                'nullable',
                Rule::enum(StreetType::class),
            ],
            'currentAddress.state' => [
                'required',
                Rule::enum(State::class),
            ],
            'currentAddress.countryCode' => [
                'sometimes',
                'nullable',
                Rule::enum(CountryCodeType::class),
            ],
            'currentAddress.type' => [
                'sometimes',
                'nullable',
                Rule::enum(AddressType::class),
            ],
            'previousAddress' => [
                'array',
            ],
            ...Ruleset::address('previousAddress.'),
            'previousAddress.unitNumber' => [
                'sometimes',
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
                'nullable',
                Rule::enum(State::class),
            ],
            'previousAddress.countryCode' => [
                'sometimes',
                'nullable',
                Rule::enum(CountryCodeType::class),
            ],
            'previousAddress.type' => [
                'sometimes',
                'nullable',
                Rule::enum(AddressType::class),
            ],
            'driversLicenceNumber' => [
                'nullable',
                'string',
                'max:50',
            ],
            'gender' => [
                'required',
                'nullable',
                Rule::enum(Gender::class),
            ],
            'dateOfBirth' => [
                'sometimes',
                'string',
                'date_format:Y-m-d',
            ],
            'employerName' => [
                'nullable',
                'string',
                'max:100',
            ],
            'scorecardId' => [
                'required',
                'array',
                'between:1,3',
            ],
            'scorecardId.*' => [
                Rule::enum(InterfaceScoreCard::class),
            ],
            'fileNumber' => [
                'nullable',
                'string',
                'max:10',
            ],
            'enquiryAmount' => [
                'nullable',
                'integer',
                'max:10000000',
            ],
            'accountTypeCode' => [
                Rule::enum(ConsumerAccountTypeCode::class),
            ],
            'consentAndReport' => [
                'required',
                'between:1,2',
            ],
            'consentAndReport.*' => [
                'required',
                Rule::enum(ConsentAndReport::class),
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
