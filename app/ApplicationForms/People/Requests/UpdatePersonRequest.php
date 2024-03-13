<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\Enums\Applications\BankruptcyClaimed;
use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Enum\Values\Visa;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rules\Enum;

class UpdatePersonRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        $now = Date::now()->timestamp;

        return [
            'personalDetails.firstName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.lastName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.middleName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.dateOfBirth' => [
                'nullable',
                'date',
            ],
            'personalDetails.phone' => [
                'nullable',
                new AustralianPhone,
            ],
            'personalDetails.otherPhone' => [
                'nullable',
                new AustralianPhone,
            ],
            'personalDetails.email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'personalDetails.gender' => [
                'nullable',
                new AcceptedEnum(Gender::class),
            ],
            'personalDetails.maritalStatus' => [
                'nullable',
                new AcceptedEnum(MaritalStatus::class),
            ],
            'personalDetails.employmentType' => [
                'nullable',
                new AcceptedEnum(Income::class),
            ],
            'personalDetails.employmentStartDate' => [
                'nullable',
                'date',
            ],
            'personalDetails.employmentJobStatus' => [
                'nullable',
                new AcceptedEnum(EmploymentJobStatus::class),
            ],
            'dependants.numberOfDependants' => [
                'nullable',
                'integer',
                'max:10',
                'min:0',
            ],
            'dependants.ageOfDependants' => [
                'nullable',
                'array',
            ],
            'dependants.ageOfDependants.*' => [
                'integer',
                'max:99',
                'min:0',
            ],
            'citizenshipInformation.primaryCountryOfCitizenship' => [
                'nullable',
                new AcceptedEnum(Country::class),
            ],
            'citizenshipInformation.secondaryCountryOfCitizenship' => [
                'nullable',
                new AcceptedEnum(Country::class),
            ],
            'citizenshipInformation.visaExpiryDate' => [
                'nullable',
                'date',
                'after:'.date('Y-m-d', $now),
            ],
            'citizenshipInformation.visaType' => [
                'nullable',
                new AcceptedEnum(Visa::class),
            ],
            'idInformation.driversLicence.licenceNumber' => [
                'nullable',
                'string',
                'max:255',
            ],
            'idInformation.driversLicence.expiryDate' => [
                'nullable',
                'date',
                'after:'.date('Y-m-d', $now),
            ],
            'idInformation.driversLicence.issuingState' => [
                'nullable',
                new AcceptedEnum(State::class),
            ],
            'idInformation.driversLicence.cardNumber' => [
                'nullable',
                'string',
                'max:255',
            ],
            'idInformation.medicare.number' => [
                'nullable',
                'string',
                'max:255',
            ],
            'idInformation.medicare.expiryDate' => [
                'nullable',
                'date',
                'after:'.date('Y-m-d', $now),
            ],
            'idInformation.medicare.position' => [
                'nullable',
                'integer',
                'max:6',
            ],
            'idInformation.medicare.cardType' => [
                'nullable',
                new AcceptedEnum(MedicareColourOfCard::class),
            ],
            'idInformation.passport.number' => [
                'nullable',
                'string',
                'max:255',
            ],
            'idInformation.passport.countryOfIssue' => [
                'nullable',
                new AcceptedEnum(Country::class),
            ],
            'idInformation.passport.issueDate' => [
                'nullable',
                'date',
            ],
            'idInformation.passport.expiryDate' => [
                'nullable',
                'date',
                'after:'.date('Y-m-d', $now),
            ],
            'idInformation.proofOfAge.number' => [
                'nullable',
                'string',
                'max:255',
            ],
            'idInformation.proofOfAge.issuingState' => [
                'nullable',
                new AcceptedEnum(State::class),
            ],
            'creditInformation.comprehensiveCreditScore' => [
                'nullable',
                'integer',
                'min:0',
                'max:1200',
            ],
            'creditInformation.oneScore' => [
                'nullable',
                'integer',
            ],
            'creditInformation.oneToOneScore' => [
                'nullable',
                'integer',
            ],
            'creditInformation.negativeDataScore' => [
                'nullable',
                'integer',
            ],
            'creditInformation.creditDefaults' => [
                'nullable',
                new AcceptedEnum(CreditStatus::class),
            ],
            'creditInformation.bankruptcyClaimed' => [
                'nullable',
                new Enum(BankruptcyClaimed::class),
            ],
            'creditInformation.bankruptyPart9' => [
                'nullable',
                'boolean',
            ],
            'creditInformation.bankruptcyDeclaredDate' => [
                'nullable',
                'date',
            ],
            'creditInformation.bankruptcyDischargedDate' => [
                'nullable',
                'date',
            ],
        ];
    }
}
