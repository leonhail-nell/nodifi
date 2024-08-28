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

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns 404 when no income', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    AddApplicationPart::make($application)
        ->add(
            $business = Business::make([
                'kind_id' => (string) Kinds\Business::company(),
            ])
        )
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.business.show', [
        'application' => $application->guid,
        'business' => $business->id,
    ]))
        ->assertNotFound();
});

it('fails when an invalid business is supplied', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    $business = Business::factory()
        ->for($application)
        ->create();

    getJson(route('api.v2.applications.forms.incomes.business.show', [
        'application' => $application->guid,
        'business' => $business->id,
    ]))
        ->assertNotFound();
});

it('returns business income data', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    AddApplicationPart::make($application)
        ->add(
            $business = Business::make([
                'kind_id' => (string) Kinds\Business::company(),
            ])
        )
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    $business->incomes()->save(
        Income::factory()
            ->for($application)
            ->create([
                'kind_id' => Kinds\Income::businessIncome()->value,
                'income_verification_method' => IncomeVerificationMethod::fullDocumentation()->value,
                'reporting_period' => ReportingPeriod::projected()->value,
                'revenue' => 1000,
                'depreciation' => 500,
                'profit_before_tax_annual' => 250,
            ])
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.business.show', [
        'application' => $application->guid,
        'business' => $business->id,
    ]))
        ->assertOk()
        ->assertJsonStructure(BusinessIncomeData::structure());
});
