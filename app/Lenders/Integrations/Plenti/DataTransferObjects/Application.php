<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Application as ApplicationModel;
use App\Models\Application\Income as IncomeApplication;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Expense;
use App\Nodifi\Enum\Values\Lookups\Plenti\DebtType;
use App\Nodifi\Money\Money;

class Application extends PlentiSubmitApplicationRequest
{
    public AddressDetail $address;

    public Applicant $applicant;

    public ?BalloonPayment $balloonPayment;

    public ?Bank $bank;

    public array $borrowerMetaInfo;

    public Broker $broker;

    public Contact $contact;

    /** @var \App\Lenders\Integrations\Plenti\DataTransferObjects\Debt[] */
    public array $debts;

    /** @var \App\Lenders\Integrations\Plenti\DataTransferObjects\Employment[] */
    public array $employment;

    public Expenses $expenses;

    public Finances $finances;

    public Housing $housing;

    public Income $income;

    public Loan $loan;

    public TermsAndConditions $termsAndConditions;

    public static function fromModel(ApplicationModel $application): self
    {
        $primaryPerson = $application->getPrimaryPerson();
        $spouseOfPrimaryPerson = $application->people->first->isNonBorrower();
        $primaryBusiness = $application->primaryBusiness();
        $currentOccupancy = $primaryPerson->current_occupancy;
        $previousOccupancy = $primaryPerson->previous_occupancy;
        $livingExpense = $application->expenses->firstWhere('kind_id', Expense::livingExpenses());

        $parameters = [
            'applicant' => Applicant::fromModel($primaryPerson),
            'contact' => Contact::fromModel($primaryPerson),
            'finances' => Finances::fromModel($primaryPerson, $primaryBusiness),
            'address' => AddressDetail::fromModel($currentOccupancy, $previousOccupancy),
            'expenses' => Expenses::fromModel($primaryPerson, $livingExpense),
            'housing' => Housing::fromModel($primaryPerson, $currentOccupancy),
            'income' => Income::fromModel($primaryPerson, $spouseOfPrimaryPerson, $primaryBusiness),
            'employment' => static::mapEmployment($primaryPerson),
            'bank' => $application->loan->hasBankDetails()
                ? Bank::fromModel($application->loan)
                : null,
            'broker' => Broker::fromModel($application),
            'loan' => Loan::fromModel($application->loan, $application->purchases->first()),
            'termsAndConditions' => TermsAndConditions::fromModel($application),
            'borrowerMetaInfo' => ['sourceFromApi' => true],
        ];

        $parameters['debts'] = $primaryPerson->liabilities
            ->filter(fn (Liability $liability) => ! blank(DebtType::fromNodifi(data_get($liability, 'kind.name'))))
            ->map(fn (Liability $liability) => Debt::fromModel($application->loan, $liability))
            ->values()
            ->toArray();

        if ($application->loan->lender_submission_fields->balloon->isGreaterThan(Money::make(0)) && $application->loan->isSecured()) {
            $parameters['balloonPayment'] = BalloonPayment::fromModel($application->loan);
        }

        return new static($parameters);
    }

    private static function mapEmployment(Person $person)
    {
        return $person
            ->incomes
            ->reject(fn (IncomeApplication $income) => $income->isSecondary())
            ->map(fn (IncomeApplication $income) => Employment::fromModel($income))
            ->values()
            ->toArray();
    }
}
