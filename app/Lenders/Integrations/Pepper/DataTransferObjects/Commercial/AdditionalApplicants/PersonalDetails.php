<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants;

use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\DriversLicence;
use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\IdCard;
use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\OtherName;
use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\Passport;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Gender;
use App\Lenders\Integrations\Pepper\Enum\MaritalStatus;
use App\Lenders\Integrations\Pepper\Enum\ResidencyStatus;
use App\Models\Application\Person;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class PersonalDetails extends DataTransferObject
{
    public ?string $applicantId;

    public ?Stringable $country;

    public ?CarbonInterface $dateOfBirth;

    public ?DriversLicence $driversLicence;

    public ?string $email;

    public string $firstName;

    public ?Gender $gender;

    public ?Stringable $homePhone;

    public ?IdCard $idCard;

    public string $lastName;

    public ?MaritalStatus $maritalStatus;

    public ?string $middleName;

    public ?Stringable $mobile;

    public ?int $numberOfDependants;

    public ?OtherName $otherName;

    public ?Passport $passport;

    public ?ResidencyStatus $residencyStatus;

    public ?string $title;

    public ?Stringable $workPhone;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'country' => Str::of($parameters['country'] ?? null)->toCountryCode(),
            'dateOfBirth' => Date::parse($parameters['dateOfBirth'] ?? null),
            'gender' => Gender::tryFrom($parameters['gender'] ?? null),
            'homePhone' => Str::of($parameters['homePhone'])->toAustralianPhoneNumber(),
            'maritalStatus' => MaritalStatus::tryFrom($parameters['maritalStatus'] ?? null),
            'mobile' => Str::of($parameters['mobile'] ?? null)->toMobileNumber(),
            'residencyStatus' => ResidencyStatus::tryFrom($parameters['residencyStatus'] ?? null),
            'workPhone' => Str::of($parameters['workPhone'] ?? null)->toAustralianPhoneNumber(),
        ]));
    }

    public static function fromPerson(Person $person): self
    {
        return new self([
            'country' => $person->primary_country_of_citizenship,
            'dateOfBirth' => $person->date_of_birth,
            'driversLicence' => $person->hasDriversLicence() ? DriversLicence::fromModel($person) : null,
            'email' => $person->email,
            'firstName' => $person->first_name,
            'gender' => $person->gender,
            'homePhone' => $person->other_phone,
            'lastName' => $person->last_name,
            'maritalStatus' => $person->marital_status,
            'middleName' => $person->middle_name,
            'mobile' => $person->mobile_phone,
            'numberOfDependants' => $person->number_of_dependants,
            'passport' => $person->hasPassport() ? Passport::fromModel($person) : null,
            'residencyStatus' => $person->lender_pepper_residency,
            'title' => $person->title,
        ]);
    }

    public function toArray(): array
    {
        return collect(array_merge(array_of_strings(parent::toArray(), except: [
            'dateOfBirth',
            'numberOfDependants',
        ]), [
            'dateOfBirth' => $this->dateOfBirth->format('Y-m-d'),
        ]))
            ->when($this->country->is('AUS'), fn (Collection $fields) => $fields->except('country'))
            ->toArray();
    }
}
