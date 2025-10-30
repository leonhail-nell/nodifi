<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability;
use App\Lenders\Integrations\Pepper\Enum\Consumer\IncomeType;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Nodifi\Support\FinancialObjects\IncomeSplit;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('resolvces a PAYG income', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $income = $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->make([
            'overtime_pay_monthly_net' => 100,
            'bonus_monthly_net' => 100,
            'commission_monthly_net' => 100,
            'work_allowance_net_monthly' => 100,
        ])
    );

    $data = Serviceability\Income::fromModel($income);

    expect($data)
        ->incomeId->toContain($income->id)
        ->type->toBe(IncomeType::salary())
        ->amount->toFloat()->toBe(119842.0)
        ->frequency->toBe(Frequency::monthly())
        ->owner->toBe(Owner::Primary)
        ->description->toBeNull();
});

it('resolves a PAYG income for the second applicant', function () {
    $application = Application::factory()->consumerJoint()->create();

    $income = $application->secondaryPerson()->incomes()->save(
        Income::factory()->currentPaygEmployment()->make([
            'overtime_pay_monthly_net' => 100,
            'bonus_monthly_net' => 100,
            'commission_monthly_net' => 100,
            'work_allowance_net_monthly' => 100,
        ])
    );

    $data = Serviceability\Income::fromModel($income);

    expect($data)
        ->incomeId->toContain($income->id)
        ->type->toBe(IncomeType::salary())
        ->amount->toFloat()->toBe(119842.0)
        ->frequency->toBe(Frequency::monthly())
        ->owner->toBe(Owner::CoBorrower)
        ->description->toBeNull();
});

it('resolves an other income', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $income = $application->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'application_id' => $application,
            'net_monthly_amount' => 100.0,
            'income_situation' => (string) Values\IncomeSituation::current(),
            'income_period' => (string) Values\Frequency::monthly(),
            'additional_notes' => 'foo bar baz.',
            'overtime_pay_monthly_net' => 0,
            'bonus_monthly_net' => 0,
            'commission_monthly_net' => 0,
            'work_allowance_net_monthly' => 0,
        ])
    );

    $data = Serviceability\Income::fromModel($income);

    expect($data)
        ->incomeId->toContain($income->id)
        ->type->toBe(IncomeType::other())
        ->amount->toFloat()->toBe(100.0)
        ->frequency->toBe(Frequency::monthly())
        ->owner->toBe(Owner::Primary)
        ->description->toBe('foo bar baz.');
});

it('maps a rental property for both applicants', function () {
    $application = Application::factory()->consumerJoint()->create();

    $income = $application->primaryApplicant()->incomes()->save(
        Income::factory()->current()->make([
            'application_id' => $application,
            'kind_id' => (string) Kinds\Income::rentalIncome(),
            'investment_income' => 1000,
            'income_period' => (string) Values\Frequency::monthly(),
            'overtime_pay_monthly_net' => 0,
            'bonus_monthly_net' => 0,
            'commission_monthly_net' => 0,
            'work_allowance_net_monthly' => 0,
        ])
    );

    $income->people()->save($application->secondaryPerson());

    IncomeSplit::make($income->refresh())->split(25);

    $data = Serviceability\Income::fromModel($income->refresh());

    expect($data)
        ->incomeId->toContain($income->id)
        ->type->toBe(IncomeType::rental())
        ->amount->toFloat()->toBe(1000.0)
        ->frequency->toBe(Frequency::monthly())
        ->owner->toBe(Owner::Joint)
        ->description->toBeNull();
});

it('maps a rental property for the primary applicant with an nbs', function () {
    $application = Application::factory()->consumerIndividualNbs()->create();

    $income = $application->primaryApplicant()->incomes()->save(
        Income::factory()->current()->make([
            'application_id' => $application,
            'kind_id' => (string) Kinds\Income::rentalIncome(),
            'investment_income' => 1000,
            'income_period' => (string) Values\Frequency::monthly(),
            'overtime_pay_monthly_net' => 0,
            'bonus_monthly_net' => 0,
            'commission_monthly_net' => 0,
            'work_allowance_net_monthly' => 0,
        ])
    );

    $income->people()->save($application->secondaryPerson());

    IncomeSplit::make($income->refresh())->split(25);

    $data = Serviceability\Income::fromModel($income);

    expect($data)
        ->incomeId->toContain($income->id)
        ->type->toBe(IncomeType::rental())
        ->amount->toFloat()->toBe(250.0)
        ->frequency->toBe(Frequency::monthly())
        ->owner->toBe(Owner::Primary)
        ->description->toBeNull();
});

it('maps a rental property for the primary applicant', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $income = $application->primaryApplicant()->incomes()->save(
        Income::factory()->current()->make([
            'application_id' => $application,
            'kind_id' => (string) Kinds\Income::rentalIncome(),
            'investment_income' => 1000,
            'income_period' => (string) Values\Frequency::monthly(),
            'overtime_pay_monthly_net' => 0,
            'bonus_monthly_net' => 0,
            'commission_monthly_net' => 0,
            'work_allowance_net_monthly' => 0,
        ])
    );

    $data = Serviceability\Income::fromModel($income);

    expect($data)
        ->incomeId->toContain($income->id)
        ->type->toBe(IncomeType::rental())
        ->amount->toFloat()->toBe(1000.0)
        ->frequency->toBe(Frequency::monthly())
        ->owner->toBe(Owner::Primary)
        ->description->toBeNull();
});
