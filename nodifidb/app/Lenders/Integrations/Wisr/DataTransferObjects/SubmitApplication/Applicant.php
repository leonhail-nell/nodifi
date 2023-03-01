<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Address;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant as BaseApplicant;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Contact;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\HouseholdDetails;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\InvestmentProperty;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\SignificantPlannedChanges;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\Wisr\BankStatementPreference;
use App\Nodifi\Enum\Values\Lookups\Wisr\Title;

final class Applicant extends BaseApplicant
{
    public BankStatementPreference $bankStatementPreference;

    public Declarations $declarations;

    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Employment[] */
    public array $employments;

    public FinancialDetails $financialDetails;

    public ?string $illionDocumentId;

    public InvestmentProperty $investmentProperty;

    public SignificantPlannedChanges $significantPlannedChanges;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'bankStatementPreference' => BankStatementPreference::from($parameters['bankStatementPreference']),
        ]));
    }

    public static function fromModel(Person $person): self
    {
        return new static([
            'addresses' => Address::fromPerson($person),
            'bankStatementPreference' => BankStatementPreference::from(
                $person->lender_wisr_bank_statement_preference,
            ),
            'contact' => Contact::fromModel($person),
            'declarations' => Declarations::fromModel($person),
            'doB' => $person->date_of_birth->format('d/m/Y'),
            'employments' => Employment::fromPerson($person),
            'financialDetails' => FinancialDetails::fromModel($person),
            'firstName' => $person->first_name,
            'householdDetails' => HouseholdDetails::fromModel($person),
            'identities' => Identities::fromModel($person),
            'illionDocumentId' => $person->lender_wisr_illion_document,
            'investmentProperty' => InvestmentProperty::fromModel($person),
            'lastName' => $person->last_name,
            'middleName' => $person->middle_name,
            'significantPlannedChanges' => SignificantPlannedChanges::fromModel($person),
            'title' => Title::from($person->title),
            'totalIncomeBeforeTax' => floor(
                $person->incomes->reject->isPrevious()->sum('gross_annual_income'),
            ),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'bankStatementPreference' => (string) $this->bankStatementPreference,
        ]);
    }
}
