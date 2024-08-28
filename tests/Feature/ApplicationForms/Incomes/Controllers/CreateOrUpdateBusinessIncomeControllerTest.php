<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Data\Responses\BusinessIncomeData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\ReportingPeriod;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->resolveActor('user'),
    ]);
});

it('authorises user', function () {
    $this->application
        ->owner()->associate($this->resolveActor('admin'))
        ->save();

    AddApplicationPart::make($this->application)
        ->add(
            $business = Business::make([
                'kind_id' => (string) Kinds\Business::company(),
            ])
        )
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    postJson(route('api.v2.applications.forms.incomes.business.income.store', [
        'application' => $this->application->guid,
        'business' => $business->id,
    ]))->assertForbidden();
});

it('creates business income record when one does not exist', function () {
    AddApplicationPart::make($this->application)
        ->add(
            $business = Business::make([
                'kind_id' => (string) Kinds\Business::company(),
            ])
        )
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    postJson(route('api.v2.applications.forms.incomes.business.income.store', [
        'application' => $this->application->guid,
        'business' => $business->id,
    ]), [
        'incomeVerificationMethod' => IncomeVerificationMethod::fullDocumentation()->value,
        'reportingPeriod' => ReportingPeriod::projected(),
        'revenue' => '1000',
        'depreciation' => '500',
        'profitBeforeTaxAnnual' => '250',
    ])
        ->assertCreated()
        ->assertJsonStructure(BusinessIncomeData::structure());

    assertDatabaseCount('incomes', 1);
    assertDatabaseHas('incomes', [
        'application_id' => $this->application->id,
        'kind_id' => Kinds\Income::businessIncome()->value,
        'income_verification_method' => IncomeVerificationMethod::fullDocumentation()->value,
        'reporting_period' => ReportingPeriod::projected()->value,
        'revenue' => 1000,
        'depreciation' => 500,
        'profit_before_tax_annual' => 250,
    ]);
});

it('updates business income record when one exists', function () {
    AddApplicationPart::make($this->application)
        ->add(
            $business = Business::make([
                'kind_id' => (string) Kinds\Business::company(),
            ])
        )
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    $business->incomes()->save(Income::make([
        'kind_id' => (string) Kinds\Income::businessIncome(),
        'incomeVerificationMethod' => IncomeVerificationMethod::fullDocumentation()->value,
        'reportingPeriod' => ReportingPeriod::projected(),
        'revenue' => '1000',
        'depreciation' => '500',
        'profitBeforeTaxAnnual' => '250',
    ])->application()->associate($this->application));

    postJson(route('api.v2.applications.forms.incomes.business.income.store', [
        'application' => $this->application->guid,
        'business' => $business->id,
    ]), [
        'incomeVerificationMethod' => IncomeVerificationMethod::liteDocumentation()->value,
        'reportingPeriod' => ReportingPeriod::previousFY(),
        'revenue' => '2000',
        'depreciation' => '1000',
        'profitBeforeTaxAnnual' => '500',
    ])
        ->assertCreated()
        ->assertJsonStructure(BusinessIncomeData::structure());

    assertDatabaseCount('incomes', 1);
    assertDatabaseHas('incomes', [
        'application_id' => $this->application->id,
        'kind_id' => Kinds\Income::businessIncome()->value,
        'income_verification_method' => IncomeVerificationMethod::liteDocumentation()->value,
        'reporting_period' => ReportingPeriod::previousFY()->value,
        'revenue' => 2000,
        'depreciation' => 1000,
        'profit_before_tax_annual' => 500,
    ]);
});
