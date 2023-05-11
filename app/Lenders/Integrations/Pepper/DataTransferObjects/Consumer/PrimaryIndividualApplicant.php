<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\ApplicantNccp;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\DriversLicence;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\JointIncomeDeclaration;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Passport;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\PrimaryIndividualApplicant\Addresses;
use App\Lenders\Integrations\Pepper\DataTransferObjects\TermsAndConditions;
use App\Lenders\Integrations\Pepper\Enum\ResidencyStatus;
use App\Models\Application\Person;

final class PrimaryIndividualApplicant extends Applicant
{
    public Addresses $addresses;

    public ?JointIncomeDeclaration $jointIncomeDeclaration;

    public static function fromModel(Person $person): self
    {
        return new self([
            'addresses' => Addresses::fromModel($person),
            'applicantId' => $person->id,
            'applicantNCCP' => ApplicantNccp::fromModel($person),
            'country' => $person->primary_country_of_citizenship,
            'dateOfBirth' => $person->date_of_birth,
            'driversLicence' => $person->hasDriversLicence() ? DriversLicence::fromModel($person) : null,
            'email' => $person->email,
            'employments' => self::getEmployments($person),
            'firstName' => $person->first_name,
            'gender' => $person->gender,
            'homePhone' => $person->other_phone,
            'jointIncomeDeclaration' => ($person->application->calculation->application_type?->isConsumerIndividualNonBorrowingSpouse())
                ? JointIncomeDeclaration::fromModel($person->application->people->last())
                : null,
            'lastName' => $person->last_name,
            'maritalStatus' => $person->marital_status,
            'middleName' => $person->middle_name,
            'mobile' => $person->mobile_phone,
            'numberOfDependants' => $person->number_of_dependants,
            'passport' => $person->hasPassport() ? Passport::fromModel($person) : null,
            'privacyFlag' => TermsAndConditions::fromApplication($person->application)->privacyFlag,
            'residencyStatus' => ResidencyStatus::from($person->lender_pepper_residency),
            'title' => $person->title,
        ]);
    }
}
