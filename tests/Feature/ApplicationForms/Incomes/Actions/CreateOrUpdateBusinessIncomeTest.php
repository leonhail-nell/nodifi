<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Actions\CreateOrUpdateBusinessIncome;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\ReportingPeriod;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function PHPUnit\Framework\assertEquals;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->resolveActor('user'),
    ]);

    AddApplicationPart::make($this->application)
        ->add(
            $this->business = Business::make([
                'kind_id' => (string) Kinds\Business::company(),
            ])
        )
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();
});

it('creates the business income when it does not exist', function () {
    $income = (new CreateOrUpdateBusinessIncome())->__invoke(
        business: $this->business,
        incomeVerificationMethod: IncomeVerificationMethod::fullDocumentation(),
        reportingPeriod: ReportingPeriod::projected(),
        revenue: '123.45',
        depreciation: '666.66',
        profitBeforeTaxAnnual: '444.44',
    );

    assertDatabaseCount(Income::class, 1);
    assertDatabaseHas(Income::class, [
        'id' => $income->id,
        'kind_id' => Kinds\Income::businessIncome()->value,
        'income_verification_method' => IncomeVerificationMethod::fullDocumentation()->value,
        'reporting_period' => ReportingPeriod::projected()->value,
        'revenue' => '123.45',
        'depreciation' => '666.66',
        'profit_before_tax_annual' => '444.44',
    ]);
    assertEquals($income->id, $this->business->businessIncome()->id);
    assertEquals($this->application->id, $this->business->businessIncome()->application_id);
});

it('updates the business income', function () {
    $this->business->incomes()->save(Income::make([
        'kind_id' => (string) Kinds\Income::businessIncome(),
        'incomeVerificationMethod' => IncomeVerificationMethod::liteDocumentation()->value,
        'reportingPeriod' => ReportingPeriod::previousFY(),
        'revenue' => '1000',
        'depreciation' => '500',
        'profitBeforeTaxAnnual' => '250',
    ])->application()->associate($this->application));

    $income = (new CreateOrUpdateBusinessIncome())->__invoke(
        business: $this->business,
        incomeVerificationMethod: IncomeVerificationMethod::fullDocumentation(),
        reportingPeriod: ReportingPeriod::projected(),
        revenue: '123.45',
        depreciation: '666.66',
        profitBeforeTaxAnnual: '444.44',
    );

    assertDatabaseCount(Income::class, 1);
    assertDatabaseHas(Income::class, [
        'id' => $income->id,
        'kind_id' => Kinds\Income::businessIncome()->value,
        'income_verification_method' => IncomeVerificationMethod::fullDocumentation()->value,
        'reporting_period' => ReportingPeriod::projected()->value,
        'revenue' => '123.45',
        'depreciation' => '666.66',
        'profit_before_tax_annual' => '444.44',
    ]);
    assertEquals($income->id, $this->business->businessIncome()->id);
    assertEquals($this->application->id, $this->business->businessIncome()->application_id);
});
