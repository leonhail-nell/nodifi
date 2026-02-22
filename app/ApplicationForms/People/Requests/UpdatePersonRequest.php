<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Requests;

use App\Enums\Applications\BankruptcyClaimed;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Enum\Values\Visa;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdatePersonRequest extends FormRequest
{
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
            'personalDetails.otherFirstName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.otherLastName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.otherMiddleName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'personalDetails.isSoleTrader' => [
                'nullable',
                'boolean',
                Rule::excludeIf(
                    fn () => $this->application->type !== ApplicationType::commercialLending(),
                ),
            ],
            'personalDetails.dateOfBirth' => [
                'nullable',
                'date',
            ],
            'personalDetails.phone' => [
                'nullable',
                new AustralianPhone(),
            ],
            'personalDetails.otherPhone' => [
                'nullable',
                new AustralianPhone(),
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
                'max:99',
                'min:0',
            ],
            'dependants.ageOfDependants' => [
                'nullable',
                'array',
            ],
            'dependants.ageOfDependants.age' => [
                'numeric',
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
            'citizenshipInformation.visa' => [
                'nullable',
                new AcceptedEnum(Visa::class),
            ],
            'idInformation.driversLicence.licenceNumber' => [
                'nullable',
                'string',
                'max:20',
            ],
            'idInformation.driversLicence.expiryDate' => [
                'nullable',
                'date',
            ],
            'idInformation.driversLicence.state' => [
                'nullable',
                new AcceptedEnum(State::class),
            ],
            'idInformation.driversLicence.cardNumber' => [
                'nullable',
                'string',
                'max:50',
            ],
            'idInformation.medicare.number' => [
                'nullable',
                'string',
                'max:20',
            ],
            'idInformation.medicare.expiryDate' => [
                'nullable',
                'date',
            ],
            'idInformation.medicare.cardPosition' => [
                'nullable',
                'numeric',
            ],
            'idInformation.medicare.cardType' => [
                'nullable',
                new AcceptedEnum(MedicareColourOfCard::class),
            ],
            'idInformation.passport.number' => [
                'nullable',
                'string',
                'max:100',
            ],
            'idInformation.passport.countryOfIssue' => [
                'nullable',
                new AcceptedEnum(Country::class),
            ],
            'idInformation.passport.issueDate' => [
                'nullable',
                'date',
                'before:'.date('Y-m-d', $now),
            ],
            'idInformation.passport.expiryDate' => [
                'nullable',
                'date',
            ],
            'idInformation.proofOfAge.number' => [
                'nullable',
                'string',
                'max:255',
            ],
            'idInformation.proofOfAge.state' => [
                'nullable',
                new AcceptedEnum(State::class),
            ],
            'creditInformation.comprehensiveCreditScore' => [
                'nullable',
                'numeric',
            ],
            'creditInformation.oneScore' => [
                'nullable',
                'numeric',
            ],
            'creditInformation.oneToOneScore' => [
                'nullable',
                'numeric',
            ],
            'creditInformation.negativeDataScore' => [
                'nullable',
                'numeric',
            ],
            'creditInformation.creditDefaults' => [
                'nullable',
                new AcceptedEnum(CreditStatus::class),
            ],
            'creditInformation.bankruptcyClaimed' => [
                'nullable',
                new Enum(BankruptcyClaimed::class),
            ],
            'creditInformation.bankruptcyPart9' => [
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
            'individualId' => [
                'nullable',
                'string',
                Rule::exists(Individual::class, 'id')
                    ->where('owning_broker_group_id', $this->application->group_id),
            ],
        ];
    }

    public function requiresIncome(): bool
    {
        return $this->hasAny([
            'personalDetails.employmentType',
            'personalDetails.employmentStartDate',
            'personalDetails.employmentJobStatus',
        ]);
    }
}
