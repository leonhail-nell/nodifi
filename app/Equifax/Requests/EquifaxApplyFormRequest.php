<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Data\FullAddress;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ReportMethod;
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
                Rule::requiredIf($this->isPersonalDetailsReport()),
                'string',
                'max:100',
            ],
            'firstGivenName' => [
                Rule::requiredIf($this->isPersonalDetailsReport()),
                'string',
                'max:100',
            ],
            'otherGivenName' => [
                'nullable',
                'string',
                'max:100',
            ],
            'currentAddress' => [
                Rule::requiredIf($this->isPersonalDetailsReport()),
                'array',
            ],
            ...Ruleset::address('currentAddress.'),
            'currentAddress.unitNumber' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],
            'currentAddress.streetName' => [
                Rule::requiredIf($this->isPersonalDetailsReport()),
                'nullable',
                'string',
                'max:255',
            ],
            'currentAddress.streetType' => [
                'nullable',
                Rule::enum(StreetType::class),
            ],
            'currentAddress.state' => [
                Rule::requiredIf($this->isPersonalDetailsReport()),
                Rule::enum(State::class),
            ],
            'currentAddress.countryCode' => [
                'sometimes',
                'nullable',
                Rule::enum(CountryCodeType::class),
            ],
            'currentAddress.type' => [
                Rule::requiredIf($this->isPersonalDetailsReport()),
                'nullable',
                Rule::enum(AddressType::class),
            ],
            'previousAddress' => [
                'array',
                'nullable',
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
                Rule::requiredIf($this->isPersonalDetailsReport()),
                'nullable',
                Rule::enum(Gender::class),
            ],
            'dateOfBirth' => [
                Rule::requiredIf($this->isPersonalDetailsReport()),
                'string',
                'date_format:Y-m-d',
            ],
            'employerName' => [
                'nullable',
                'string',
                'max:100',
            ],
            'scorecardId' => [
                Rule::requiredIf($this->enum('permissionType', PermissionType::class) === PermissionType::Consumer),
                'array',
                'between:1,3',
            ],
            'scorecardId.*' => [
                Rule::enum(InterfaceScoreCard::class),
            ],
            'fileNumber' => [
                Rule::requiredIf($this->isFileNumberReport()),
                'nullable',
                'string',
                'max:10',
            ],
            'enquiryAmount' => [
                'nullable',
                'integer',
                'max:10000000',
            ],
            'permissionType' => [
                'required',
                Rule::enum(PermissionType::class),
            ],
            'accountTypeCode' => [
                'required',
                Rule::when($this->enum('permissionType', PermissionType::class) === PermissionType::Consumer,
                    [Rule::enum(ConsumerAccountTypeCode::class)],
                    [Rule::enum(CommercialAccountTypeCode::class)]
                ),
            ],
            'consentAndReport' => [
                'required',
                'between:1,2',
            ],
            'consentAndReport.*' => [
                'required',
                Rule::enum(ConsentAndReport::class),
            ],
            'reportMethod' => [
                'required',
                Rule::enum(ReportMethod::class),
            ],
        ];
    }

    public function description(): string
    {
        if (filled($this->fileNumber)) {
            return $this->fileNumber;
        }

        return vsprintf('%s %s%s', [
            $this->firstGivenName,
            $this->familyName,
            filled($this->currentAddress) ? sprintf(' - %s', (string) FullAddress::from($this->currentAddress ?? [])) : null,
        ]);
    }

    private function isPersonalDetailsReport(): bool
    {
        return $this->enum('reportMethod', ReportMethod::class) === ReportMethod::PersonalDetails;
    }

    private function isFileNumberReport(): bool
    {
        return $this->enum('reportMethod', ReportMethod::class) === ReportMethod::FileNumber;
    }
}
