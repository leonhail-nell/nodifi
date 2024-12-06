<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Feasibility\Controllers;

use App\ApplicationForms\Feasibility\Controllers\GetBusinessCalculatorController;
use App\Calculators\Enums\CalculatorType as EnumsCalculatorType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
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

    $business = Business::factory()
        ->for($this->application)
        ->create();

    $business2 = Business::factory()
        ->for($this->application)
        ->create();

    $calculator = Calculator::factory()
        ->for(Application::factory())
        ->create([
            'type' => EnumsCalculatorType::BusinessActivityStatement,
        ]);

    $calculator2 = Calculator::factory()
        ->for(Application::factory())
        ->create([
            'type' => EnumsCalculatorType::BusinessActivityStatement,
        ]);

    $calculator->businesses()->attach($business);
    $calculator2->businesses()->attach($business2);
});

describe(GetBusinessCalculatorController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.forms.feasibility.businesses', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('it returns business calculators with default pagination', function () {
        getJson(route('api.v2.applications.forms.feasibility.businesses', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('data'))
                    ->toHaveCount(2);

                expect($response->json('meta'))
                    ->current_page->toEqual(1)
                    ->per_page->toEqual(15)
                    ->total->toEqual(2);
            });
    });

    it('it returns business calculators with custom pagination', function () {
        getJson(route('api.v2.applications.forms.feasibility.businesses', [
            'application' => $this->application->guid,
            'page' => 1,
            'per_page' => 25,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('data'))
                    ->toHaveCount(2);

                expect($response->json('meta'))
                    ->current_page->toEqual(1)
                    ->per_page->toEqual(25)
                    ->total->toEqual(2);
            });
    });

    it('it returns only business calculators with calculators attach', function () {
        Business::factory()
            ->for($this->application)
            ->create();

        getJson(route('api.v2.applications.forms.feasibility.businesses', [
            'application' => $this->application->guid,
            'page' => 1,
            'per_page' => 25,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('data'))
                    ->toHaveCount(2);

                expect($response->json('meta'))
                    ->current_page->toEqual(1)
                    ->per_page->toEqual(25)
                    ->total->toEqual(2);
            });
    });

    it('it returns only business calculators without scorecard', function () {
        $business3 = Business::factory()
            ->for($this->application)
            ->create();

        $scorecard = Calculator::factory()
            ->for(Application::factory())
            ->create([
                'type' => EnumsCalculatorType::FinancialScorecard,
            ]);

        $scorecard->businesses()->attach($business3);

        getJson(route('api.v2.applications.forms.feasibility.businesses', [
            'application' => $this->application->guid,
            'page' => 1,
            'per_page' => 25,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('data'))
                    ->toHaveCount(2);

                expect($response->json('meta'))
                    ->current_page->toEqual(1)
                    ->per_page->toEqual(25)
                    ->total->toEqual(2);
            });
    });
});
