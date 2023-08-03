<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;

use App\Lenders\Integrations\FinanceOne\Enum\Gender;
use App\Lenders\Integrations\FinanceOne\Enum\MaritalStatus;
use App\Lenders\Integrations\FinanceOne\Enum\ResidencyStatus;
use App\Lenders\Integrations\FinanceOne\Enum\VisaType;
use App\Models\Application\Person;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\DataTransferObject;

final class Personal extends DataTransferObject
{
    public bool $isExistingClient;

    public string $title;

    public string $firstName;

    public ?string $middleNames;

    public string $lastName;

    public CarbonInterface $dateOfBirth;

    public Gender $sex;

    public ResidencyStatus $residencyStatus;

    public ?VisaType $visaType;

    public MaritalStatus $maritalStatus;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\ContactMethod[] */
    public array $contactMethods;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dateOfBirth' => Date::parse($parameters['dateOfBirth']),
            'sex' => Gender::from($parameters['sex']),
            'visaType' => VisaType::tryFrom($parameters['visaType']),
            'maritalStatus' => MaritalStatus::from($parameters['maritalStatus']),
        ]));
    }

    public static function fromPerson(Person $person): self
    {
        return new self([
            'isExistingClient' => $person->lender->financeOne->isExistingClient,
            'title' => $person->title,
            'firstName' => $person->first_name,
            'middleNames' => $person->middle_name,
            'lastName' => $person->last_name,
            'dateOfBirth' => $person->date_of_birth,
            'sex' => Gender::fromNodifi($person->gender),
            'residencyStatus' => ResidencyStatus::citizenship($person->primary_country_of_citizenship),
            'visaType' => VisaType::fromNodifi($person->visa) ?? VisaType::notListed(),
            'maritalStatus' => MaritalStatus::fromNodifi($person->marital_status),
            'contactMethods' => [
                ContactMethod::fromPerson($person),
            ],
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'dateOfBirth',
            'isExistingClient',
        ]), [
            'dateOfBirth' => $this->dateOfBirth->format('Y-m-d'),
        ]);
    }
}
