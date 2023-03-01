<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Address;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant as BaseApplicant;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Contact;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\HouseholdDetails;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\InvestmentProperty;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\Wisr\Title;

final class Applicant extends BaseApplicant
{
    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate\Employment[] */
    public array $employments;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'employments' => $parameters['employments'],
        ]));
    }

    public static function fromModel(Person $person): self
    {
        return new static([
            'addresses' => Address::fromPerson($person),
            'contact' => Contact::fromModel($person),
            'doB' => $person->date_of_birth->format('d/m/Y'),
            'employments' => Employment::fromPerson($person),
            'firstName' => $person->first_name,
            'householdDetails' => HouseholdDetails::fromModel($person),
            'identities' => Identities::fromModel($person),
            'investmentProperty' => InvestmentProperty::fromModel($person),
            'lastName' => $person->last_name,
            'middleName' => $person->middle_name,
            'title' => Title::from($person->title),
            'totalIncomeBeforeTax' => floor($person->incomes->reject->isPrevious()->sum('gross_annual_income')),
        ]);
    }
}
