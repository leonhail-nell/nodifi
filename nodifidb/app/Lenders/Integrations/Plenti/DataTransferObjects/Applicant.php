<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Lenders\Integrations\Plenti\Enum\VisaStatus;
use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\Plenti\MaritalStatus;
use Illuminate\Support\Arr;

class Applicant extends PlentiSubmitApplicationRequest
{
    public DateOfBirth $dateOfBirth;

    public string $firstName;

    public string $lastName;

    public MaritalStatus $maritalStatus;

    public ?string $middleName;

    public ?VisaStatus $residency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'maritalStatus' => MaritalStatus::from(Arr::get($parameters, 'maritalStatus')),
            'residency' => VisaStatus::tryFrom(Arr::get($parameters, 'residency')),
        ]));
    }

    public static function fromModel(Person $person): self
    {
        return new static([
            'firstName' => $person->first_name,
            'middleName' => $person->middle_name,
            'lastName' => $person->last_name,
            'dateOfBirth' => [
                'isoString' => $person->date_of_birth,
            ],
            'maritalStatus' => MaritalStatus::fromNodifi($person->marital_status),
            'residency' => VisaStatus::fromPerson($person),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'middleName' => (string) $this->middleName,
            'maritalStatus' => (string) $this->maritalStatus,
            'residency' => (string) $this->residency,
        ]);
    }

    protected static function rules(): array
    {
        return [
            'firstName' => [
                'filled',
            ],
            'lastName' => [
                'filled',
            ],
        ];
    }
}
