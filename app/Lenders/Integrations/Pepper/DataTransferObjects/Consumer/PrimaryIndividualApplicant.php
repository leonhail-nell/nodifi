<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Enums\TermSlug;
use App\Exceptions\ApplicationException;
use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\DriversLicence;
use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\OtherName;
use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\Passport;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\ApplicantNccp;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\JointIncomeDeclaration;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\PrimaryIndividualApplicant\Addresses;
use App\Lenders\Integrations\Pepper\Enum\Consumer\Title;
use App\Lenders\Integrations\Pepper\Enum\Gender;
use App\Lenders\Integrations\Pepper\Enum\ResidencyStatus;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values;
use Illuminate\Support\Str;

final class PrimaryIndividualApplicant extends Applicant
{
    public Addresses $addresses;

    public ?JointIncomeDeclaration $jointIncomeDeclaration;

    public static function fromModel(Person $person): self
    {
        $application = $person->application ?: throw ApplicationException::noApplication($person);

        return new self([
            'addresses' => Addresses::fromModel($person),
            'applicantId' => $person->external_identifier,
            'applicantNCCP' => ApplicantNccp::fromModel($application),
            'country' => $person->primary_country_of_citizenship,
            'dateOfBirth' => $person->date_of_birth,
            'driversLicence' => $person->hasDriversLicence()
                ? DriversLicence::fromModel($person)
                : null,
            'email' => $person->email ?: '',
            'employments' => self::getEmployments($person),
            'firstName' => $person->first_name,
            'gender' => Gender::fromNodifi($person->gender),
            'homePhone' => Str::remove(' ', $person->other_phone ?: ''),
            'jointIncomeDeclaration' => filled($nbs = $application->people->first->isNonBorrower())
                ? JointIncomeDeclaration::fromModel($nbs)
                : null,
            'lastName' => $person->last_name,
            'maritalStatus' => $person->marital_status,
            'middleName' => $person->middle_name,
            'mobile' => Str::remove(' ', $person->mobile_phone ?: ''),
            'numberOfDependants' => $person->number_of_dependants,
            'passport' => $person->hasPassport()
                ? Passport::fromModel($person)
                : null,
            'privacyFlag' => $person
                ->commitments
                ->contains->hasTerm(TermSlug::PepperPrivacy001),
            'residencyStatus' => ResidencyStatus::fromPerson($person),
            'title' => Title::fromNodifi(
                Values\Gender::whenFilled($person->gender),
                Values\MaritalStatus::whenFilled($person->marital_status)
            )?->value ?: '',
            'otherName' => $person->hasOtherName()
                ? OtherName::fromPerson($person)
                : null,
        ]);
    }
}
