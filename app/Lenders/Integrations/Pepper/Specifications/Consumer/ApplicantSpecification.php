<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications\Consumer;

use App\Lenders\Integrations\Pepper\Rules\PepperDriversLicenceCardNumber;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\ValidatorSpecification;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use Illuminate\Validation\Rule;

class ApplicantSpecification extends ValidatorSpecification
{
    public function __construct(
        private Person $person,
    ) {}

    public function rules(): array
    {
        return [
            'Gender' => [
                'required',
                Rule::in([
                    Gender::male()->value,
                    Gender::female()->value,
                ]),
            ],
            'Marital Status' => [
                'required',
                $this->person->isNonPrimaryApplicant() ? Rule::in([
                    MaritalStatus::married(),
                    MaritalStatus::deFacto(),
                ]) : null,
                $this->person->isPrimaryApplicant() ? new AcceptedEnum(MaritalStatus::class) : null,
            ],
            'First Name' => [
                'required',
                'string',
                'max:40',
                'regex:/^[^|]*$/',
            ],
            'Middle Name' => [
                'nullable',
                'string',
                'max:80',
                'regex:/^[^|]*$/',
            ],
            'Last Name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[^|]*$/',
            ],
            'Date of Birth' => [
                'required',
                'date',
            ],
            'Mobile' => [
                'required',
                'string',
                'regex:/^[^|]*$/',
                'starts_with:04',
                'max:10',
            ],
            'Email' => [
                'required',
                'string',
                'regex:/^[^|]*$/',
                'max:255',
            ],
            'Number of Dependants' => [
                'required',
                'min:0',
                'max:100',
            ],
            'Other Phone' => [
                'nullable',
                'string',
                new AustralianPhone(),
                'starts_with:02,03,07,08',
            ],
            'Current Address' => [
                'required',
            ],
            'Drivers Licence Number' => [
                'nullable',
                'string',
                'regex:/^[^|]*$/',
                'max:10',
            ],
            'Drivers Licence State' => [
                'nullable',
                'string',
                new AcceptedEnum(State::class),
            ],
            'Drivers Licence Expiry' => [
                'nullable',
                'date',
                'after:today',
            ],
            'Drivers Licence Card Number' => [
                'nullable',
                'string',
                'max:10',
                new PepperDriversLicenceCardNumber(
                    state: State::tryFrom($this->person->drivers_licence_state)
                ),
            ],
            'Complete Drivers Licence' => [
                'declined',
            ],
            'Passport Number' => [
                'nullable',
                'string',
                'regex:/^[^|]*$/',
                'max:30',
            ],
            'Passport Expiry' => [
                'nullable',
                'date',
                'after:today',
            ],
            'Passport Country' => [
                'nullable',
                new AcceptedEnum(Country::class),
            ],
            'Age' => [
                'required',
                'integer',
                'min:18',
                'max:100',
            ],
            'Complete Passport' => [
                'declined',
            ],
            'Address History' => [
                'accepted',
            ],
            'Employment History' => [
                'accepted',
            ],
            'ID Present' => [
                'accepted',
            ],
            'Has Income' => [
                'accepted',
            ],
            'Applicant is an Adult' => [
                'accepted',
            ],
        ];
    }

    public function data(): array
    {
        return [
            'Gender' => $this->person->gender,
            'Marital Status' => $this->person->marital_status,
            'First Name' => $this->person->first_name,
            'Middle Name' => $this->person->middle_name,
            'Last Name' => $this->person->last_name,
            'Date of Birth' => $this->person->date_of_birth,
            'Mobile' => $this->person->mobile_phone,
            'Email' => $this->person->email,
            'Number of Dependants' => $this->person->number_of_dependants,
            'Other Phone' => $this->person->other_phone,
            'Current Address' => $this->person->occupancies->first->isCurrent(),
            'Drivers Licence Number' => $this->person->drivers_licence_number,
            'Drivers Licence State' => $this->person->drivers_licence_state,
            'Drivers Licence Expiry' => $this->person->drivers_licence_expiry,
            'Drivers Licence Card Number' => $this->person->drivers_licence_card_number,
            'Complete Drivers Licence' => $this->person->isDriversLicencePopulated() && ! $this->person->hasDriversLicence(),
            'Passport Number' => $this->person->passport_number,
            'Passport Expiry' => $this->person->passport_expiry,
            'Passport Country' => $this->person->passport_country_of_issue,
            'Complete Passport' => $this->person->isPassportPopulated() && ! $this->person->hasPassport(),
            'Address History' => $this->person->total_occupancy_duration->years >= 3,
            'Employment History' => $this->person->total_employment_history->years >= 3,
            'ID Present' => $this->person->hasDriversLicence()
                || $this->person->hasPassport(),
            'Has Income' => $this->person->incomes->isNotEmpty(),
            'Applicant is an Adult' => $this->person->isAdult(),
            'Age' => $this->person->date_of_birth?->age,
        ];
    }

    public function messages(): array
    {
        return [
            'First Name' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Middle Name' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Last Name' => [
                'regex' => 'The :attribute cannot contain the "|" character.',
            ],
            'Gender' => [
                'in' => 'The :attribute must be "Male" or "Female" in order to submit to Pepper.',
            ],
            'Current Address' => [
                'required' => 'The primary applicant must have a current address.',
            ],
            'Complete Drivers Licence' => [
                'declined' => 'The drivers licence will not be submitted as it is missing data.',
            ],
            'Complete Passport' => [
                'declined' => 'The passport will not be submitted as it is missing data.',
            ],
            'Address History' => [
                'accepted' => 'Applicant must have 3 or more years of address history.',
            ],
            'Employment History' => [
                'accepted' => 'Employment history must be greater than or equal to 3 years.',
            ],
            'ID Present' => [
                'accepted' => 'A Driver License or a Passport must be supplied.',
            ],
            'Has Income' => [
                'accepted' => 'No incomes have been added to an applicant',
            ],
            'Applicant is an Adult' => [
                'accepted' => 'Applicant must be more than 18 years old',
            ],
            'Marital Status' => [
                'in' => 'The secondary applicant\'s marital status must be "Married" or "De-facto" for Pepper applications.',
            ],
        ];
    }

    public function transform(
        SpecificationMessage $message,
        string $field,
        string $errorName,
        string $errorMessage,
    ): SpecificationMessage {
        return $message
            ->model($this->person)
            ->infoIf($field === 'Complete Drivers Licence')
            ->infoIf($field === 'Complete Passport');
    }
}
