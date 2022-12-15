<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\MaritalStatus;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOneSubmitApplicationRequest;
use App\Nodifi\Lenders\Enum\SocietyOne\NumberOfDependants;
use App\Nodifi\Lenders\Enum\SocietyOne\VisaStatus;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;

class Applicant extends SocietyOneSubmitApplicationRequest
{
    public Carbon $dateOfBirth;

    public NumberOfDependants $dependants;

    public ?string $driverLicenseNumber;

    public string $email;

    public string $firstName;

    public string $lastName;

    public string $mobileNumber;

    public MaritalStatus $relationshipStatus;

    public VisaStatus $visaStatus;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dateOfBirth' => ($dateOfBirth = Arr::get($parameters, 'dateOfBirth')) ? Date::parse($dateOfBirth) : null,
            'dependants' => NumberOfDependants::from(Arr::get($parameters, 'dependants')),
            'relationshipStatus' => MaritalStatus::from(Arr::get($parameters, 'relationshipStatus')),
            'visaStatus' => VisaStatus::from(Arr::get($parameters, 'visaStatus')),
        ]));
    }

    public static function fromModel(Application $application): self
    {
        $primaryPerson = $application->getPrimaryPerson();

        return new static([
            'firstName' => data_get($primaryPerson, 'first_name'),
            'lastName' => data_get($primaryPerson, 'last_name'),
            'dateOfBirth' => $primaryPerson->date_of_birth,
            'driverLicenseNumber' => data_get($primaryPerson, 'drivers_licence_number'),
            'email' => data_get($primaryPerson, 'email'),
            'mobileNumber' => data_get($primaryPerson, 'mobile_phone'),
            'visaStatus' => VisaStatus::fromPerson($primaryPerson),
            'relationshipStatus' => MaritalStatus::fromNodifi(data_get($primaryPerson, 'marital_status')),
            'dependants' => NumberOfDependants::fromPerson($primaryPerson),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'dateOfBirth' => $this->dateOfBirth->format('d/m/Y'),
            'dependants' => (string) $this->dependants,
            'relationshipStatus' => (string) $this->relationshipStatus,
            'visaStatus' => (string) $this->visaStatus,
        ]);
    }

    public static function rules(): array
    {
        return [
            'firstName' => [
                'filled',
            ],
            'lastName' => [
                'filled',
            ],
            'driverLicenseNumber' => [
                'filled',
            ],
            'email' => [
                'filled',
                'email',
            ],
            'mobileNumber' => [
                'filled',
            ],
        ];
    }
}
