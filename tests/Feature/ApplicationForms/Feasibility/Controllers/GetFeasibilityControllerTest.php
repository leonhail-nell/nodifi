<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Feasibility\Controllers;

use App\ApplicationForms\Feasibility\Controllers\GetFeasibilityController;
use App\ApplicationForms\Feasibility\Data\FeasibilityData;
use App\Calculators\Enums\CalculatorType as EnumsCalculatorType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Person;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);

    $this->business = Business::factory()
        ->for($this->application)
        ->create();

    $calculator = Calculator::factory()
        ->for(Application::factory())
        ->create([
            'type' => EnumsCalculatorType::FinancialScorecard,
        ]);

    $calculator->businesses()->attach($this->business);
});

describe(GetFeasibilityController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.forms.feasibility.index', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('it returns only businesses and people with calculators', function () {
        $business = Business::factory()
            ->for($this->application)
            ->createOne();

        $person = Person::factory()
            ->for($this->application)
            ->createOne();

        getJson(route('api.v2.applications.forms.feasibility.index', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->assertJsonStructure(FeasibilityData::structure())
            ->assertJsonMissing([
                'id' => $business->id,
            ])->assertJsonMissing([
                'id' => $person->id,
            ]);
    });

    it('it returns business with calculator', function () {
        getJson(route('api.v2.applications.forms.feasibility.index', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->assertJsonStructure(FeasibilityData::structure())
            ->assertJsonFragment([
                'id' => $this->business->id,
            ]);
    });

    it('it returns person with calculator', function () {
        $person = Person::factory()
            ->for($this->application)
            ->createOne();

        $calculator = Calculator::factory()
            ->for(Application::factory())
            ->create([
                'type' => EnumsCalculatorType::FinancialScorecard,
            ]);

        $calculator->people()->attach($person);

        getJson(route('api.v2.applications.forms.feasibility.index', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->assertJsonStructure(FeasibilityData::structure())
            ->assertJsonFragment([
                'id' => $person->id,
            ]);
    });
});
