<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\DriversLicence;
use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\IdCard;
use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\OtherName;
use App\Lenders\Integrations\Pepper\ApplicantIdentifiers\Passport;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\ApplicantNccp;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Employment;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Gender;
use App\Lenders\Integrations\Pepper\Enum\MaritalStatus;
use App\Lenders\Integrations\Pepper\Enum\ResidencyStatus;
use App\Models\Application\Income;
use App\Models\Application\Person;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

abstract class Applicant extends DataTransferObject
{
    public string $applicantId;

    public ApplicantNccp $applicantNCCP;

    public Stringable $country;

    public CarbonInterface $dateOfBirth;

    public ?DriversLicence $driversLicence;

    public string $email;

    /** @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Employment[] */
    public array $employments;

    public string $firstName;

    public ?Gender $gender;

    public Stringable $homePhone;

    public ?IdCard $idCard;

    public string $lastName;

    public MaritalStatus $maritalStatus;

    public ?string $middleName;

    public Stringable $mobile;

    public int $numberOfDependants;

    public ?OtherName $otherName;

    public ?Passport $passport;

    public bool $privacyFlag;

    public ResidencyStatus $residencyStatus;

    public string $title;

    public Stringable $workPhone;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'applicantId' => (string) $parameters['applicantId'],
            'country' => Str::of($parameters['country'] ?? null)->toCountryCode(),
            'dateOfBirth' => Date::parse($parameters['dateOfBirth']),
            'gender' => Gender::whenFilled((string) $parameters['gender']),
            'homePhone' => Str::of($parameters['homePhone'])->toAustralianPhoneNumber(),
            'maritalStatus' => MaritalStatus::from($parameters['maritalStatus']),
            'mobile' => Str::of($parameters['mobile'])->toMobileNumber(),
            'residencyStatus' => ResidencyStatus::from($parameters['residencyStatus']),
            'workPhone' => Str::of($parameters['workPhone'] ?? null)->toAustralianPhoneNumber(),
        ]));
    }

    protected static function getEmployments(Person $person): array
    {
        return $person
            ->incomes
            ->sortByDesc('start_date')
            ->filter(fn (Income $income) => $income->income_kind->isPaygEmployment())
            ->map(fn (Income $income) => Employment::fromModel($income))
            ->values()
            ->toArray();
    }

    public function toArray(): array
    {
        return collect(array_merge(array_of_strings(parent::toArray(), except: [
            'dateOfBirth',
            'employments',
            'numberOfDependants',
            'privacyFlag',
        ]), [
            'dateOfBirth' => $this->dateOfBirth->format('Y-m-d'),
        ]))
            ->when($this->country->is('AUS'), fn (Collection $fields) => $fields->except('country'))
            ->toArray();
    }
}
