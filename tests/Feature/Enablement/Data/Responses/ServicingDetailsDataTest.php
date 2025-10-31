<?php

declare(strict_types=1);

use App\Data\Applications\TotalExpensesData;
use App\Enablement\Data\Responses\ServicingDetailsData;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Enablement');

beforeEach(function () {
    $this->application = Application::factory()->withPrimaryIndividualApplicant()->create();
    $this->person = $this->application->primaryApplicant();

    $currentIncome = $this->application->incomes()->save(
        Income::factory()->currentPaygEmployment()->create([
            'net_monthly_amount' => 540,
            'benefit_amount' => null,
            'net_income' => null,
            'overtime_pay_monthly_net' => null,
            'bonus_monthly_net' => null,
            'commission_monthly_net' => null,
            'work_allowance_net_monthly' => null,
            'investment_income' => null,
            'revenue' => null,
            'net_standard_pay' => null,
            'gross_annual_income' => null,
            'depreciation' => null,
            'profit_before_tax_annual' => null,
        ])
    );
    $currentIncome->people()->attach($this->person);
    $currentIncome->save();

    $secondaryIncome = $this->application->incomes()->save(
        Income::factory()->make([
            'kind_id' => IncomeKind::agePension()->value,
            'income_situation' => IncomeSituation::current()->value,
            'employment_job_status' => 'Other Income',
            'net_monthly_amount' => 43.33,
            'income_period' => 'Monthly',
            'benefit_amount' => 43.33,
            'net_monthly_amount' => null,
            'net_income' => null,
            'overtime_pay_monthly_net' => null,
            'bonus_monthly_net' => null,
            'commission_monthly_net' => null,
            'work_allowance_net_monthly' => null,
            'investment_income' => null,
            'revenue' => null,
            'net_standard_pay' => null,
            'gross_annual_income' => null,
            'depreciation' => null,
            'profit_before_tax_annual' => null,
        ])
    );
    $secondaryIncome->people()->attach($this->person);
    $secondaryIncome->save();

    $expense = $this->application->expenses()->save(
        Expense::factory()->livingExpenses()->create()
    );

    $expense->people()->attach($this->person);
    $expense->save();
});

it('ensures income values are calculated correctly', function () {
    expect($dto = ServicingDetailsData::fromApplication($this->application))
        ->toBeInstanceOf(ServicingDetailsData::class)
        ->incomes->toHaveCount(1)
        ->and($dto->incomes->first())
        ->name->not->toBeNull()
        ->totalPrimaryIncome->toDecimal()->toBe('540.00')
        ->totalSecondaryIncome->toDecimal()->toBe('43.33')
        ->totalIncome->toDecimal()->toBe('583.33');
});

it('returns servicing details data correctly', function () {
    expect($dto = ServicingDetailsData::fromApplication($this->application))
        ->toBeInstanceOf(ServicingDetailsData::class)
        ->surplus->toDecimal()->toBe('-416.67')
        ->commitment->toDecimal()->toBe('29000.00')
        ->incomes->toHaveCount(1)
        ->totalMonthlyIncome->toDecimal()->toBe('583.33')
        ->and($dto->incomes->first())
        ->name->not->toBeNull()
        ->totalPrimaryIncome->toDecimal()->toBe('540.00')
        ->totalSecondaryIncome->toDecimal()->toBe('43.33')
        ->totalIncome->toDecimal()->toBe('583.33')
        ->and($dto)
        ->totalExpenses->toBeInstanceOf(TotalExpensesData::class);
});

it('returns an empty data if people has no orphan', function () {
    $this->person->parentParts()->delete();
    expect($this->person->fresh()->isOrphan())->toBeTrue();

    expect($dto = ServicingDetailsData::fromApplication($this->application->fresh()))
        ->toBeInstanceOf(ServicingDetailsData::class)
        ->incomes->toHaveCount(0)
        ->totalMonthlyIncome->toDecimal()->toBe('0.00');
});

it('returns the living expenses correctly', function () {
    expect($dto = ServicingDetailsData::fromApplication($this->application))
        ->toBeInstanceOf(ServicingDetailsData::class)
        ->and($dto->totalExpenses)
        ->toBeInstanceOf(TotalExpensesData::class)
        ->foodAndClothing->value->toBe('100.00')
        ->transport->value->toBe('100.00')
        ->utilitiesAndRates->value->toBe('100.00')
        ->lifestyle->value->toBe('100.00')
        ->tvAndComminications->value->toBe('100.00')
        ->childCareFees->value->toBe('100.00')
        ->familyExpenses->value->toBe('100.00')
        ->insurance->value->toBe('100.00')
        ->education->value->toBe('100.00')
        ->otherLivingExpenses->value->toBe('100.00')
        ->rentAndBoard->value->toBe('0.00')
        ->propertyLoans->value->toBe('0.00')
        ->assetLoans->value->toBe('0.00')
        ->unsecuredLoans->value->toBe('0.00')
        ->cardsAndCredit->value->toBe('0.00')
        ->otherLoans->value->toBe('0.00')
        ->totalLivingExpenses->value->toBe('1000.00')
        ->totalHouseholdExpenses->value->toBe('1000.00')
        ->totalFinancialExpenses->value->toBe('0.00')
        ->totalMonthlyExpense->value->toBe('1000.00');
});

it('returns an empty data if applicants have no income and expenses', function () {
    $this->person->incomes()->delete();
    $this->application->expenses()->delete();
    $this->application->loan->update([
        'actual_monthly_payments' => null,
    ]);
    expect($this->person->fresh()->incomes)->toBeEmpty();

    expect($dto = ServicingDetailsData::fromApplication($this->application->fresh()))
        ->toBeInstanceOf(ServicingDetailsData::class)
        ->surplus->toDecimal()->toBe('0.00')
        ->commitment->toBeNull()
        ->totalMonthlyIncome->toDecimal()->toBe('0.00')
        ->incomes->toHaveCount(1)
        ->and($dto->incomes->first())
        ->name->not->toBeNull()
        ->totalPrimaryIncome->toDecimal()->toBe('0.00')
        ->totalSecondaryIncome->toDecimal()->toBe('0.00')
        ->totalIncome->toDecimal()->toBe('0.00')
        ->and($dto->totalExpenses->totalMonthlyExpense->value)->toBe('0.00');
});

it('excludes orphaned expenses', function () {
    $person = $this->application->people()->save(
        Person::factory()->secondaryPerson()->make()
    );
    $expense = $this->application->expenses()->save(
        Expense::factory()->livingExpenses()->make()
    );
    $expense->people()->attach($person);
    $expense->save();

    expect($person->isOrphan())->toBeTrue();

    expect($dto = ServicingDetailsData::fromApplication($this->application))
        ->toBeInstanceOf(ServicingDetailsData::class)
        ->and($dto->totalExpenses)
        ->toBeInstanceOf(TotalExpensesData::class)
        ->totalLivingExpenses->value->toBe('1000.00')
        ->totalMonthlyExpense->value->toBe('1000.00');
});

it('should not double the sum of financial expenses if joint application', function () {
    $person = $this->application->people()->save(
        Person::factory()->secondaryPerson()->make()
    );

    $part = $this->application->parts()->save(
        Part::factory()->nonBorrowingSpouse()->make()
    );
    $part->parent()->associate($this->application->loan);
    $part->child()->associate($person);
    $part->save();

    $expense = $this->application->expenses()->save(
        Expense::factory()->mortgageOwner()->create([
            'payment_frequency' => (string) Frequency::monthly(),
            'payment_amount' => 4269.0,
        ])
    );

    $expense->people()->attach([$this->application->primaryApplicant(), $person]);
    $expense->save();

    expect($person->isOrphan())->toBeFalse();
    expect(ServicingDetailsData::fromApplication($this->application)->totalExpenses->propertyLoans->value)
        ->toBe('4269.00');
});
