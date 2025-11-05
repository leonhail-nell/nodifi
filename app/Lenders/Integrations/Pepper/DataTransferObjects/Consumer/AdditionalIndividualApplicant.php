<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Exceptions\ApplicationException;
use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\DriversLicence;
use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\Passport;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\AdditionalIndividualApplicant\Addresses;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\ApplicantNccp;
use App\Lenders\Integrations\Pepper\DataTransferObjects\TermsAndConditions;
use App\Lenders\Integrations\Pepper\Enum\RelationshipWithPrimaryIndividualApplicant;
use App\Lenders\Integrations\Pepper\Enum\ResidencyStatus;
use App\Models\Application\Person;

final class AdditionalIndividualApplicant extends Applicant
{
    public Addresses $addresses;

    public ?RelationshipWithPrimaryIndividualApplicant $relationshipWithprimaryIndividualApplicant;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'relationshipWithprimaryIndividualApplicant' => RelationshipWithPrimaryIndividualApplicant::tryFrom($parameters['relationshipWithprimaryIndividualApplicant']),
        ]));
    }

    public static function fromModel(Person $person): self
    {
        $application = $person->application ?: throw ApplicationException::noApplication($person);

        return new self([
            'addresses' => Addresses::fromModel($person),
            'applicantId' => $person->id,
            'applicantNCCP' => ApplicantNccp::fromModel($application),
            'country' => $person->primary_country_of_citizenship,
            'dateOfBirth' => $person->date_of_birth,
            'driversLicence' => $person->hasDriversLicence() ? DriversLicence::fromModel($person) : null,
            'email' => $person->email,
            'employments' => self::getEmployments($person),
            'firstName' => $person->first_name,
            'gender' => $person->gender,
            'homePhone' => $person->other_phone,
            'lastName' => $person->last_name,
            'maritalStatus' => $person->marital_status,
            'middleName' => $person->middle_name,
            'mobile' => $person->mobile_phone,
            'numberOfDependants' => $person->number_of_dependants,
            'passport' => $person->hasPassport() ? Passport::fromModel($person) : null,
            'privacyFlag' => TermsAndConditions::fromApplication($person->application)->privacyFlag,
            'relationshipWithprimaryIndividualApplicant' => RelationshipWithPrimaryIndividualApplicant::fromNodifi($person->marital_status),
            'residencyStatus' => ResidencyStatus::from($person->lender_pepper_residency),
            'title' => $person->title,
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'addresses',
            'applicantNCCP',
            'employments',
            'numberOfDependants',
            'passport',
            'privacyFlag',
        ]);
    }
}
