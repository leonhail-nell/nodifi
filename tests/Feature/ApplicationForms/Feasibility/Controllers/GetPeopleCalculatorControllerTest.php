<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Feasibility\Controllers;

use App\ApplicationForms\Feasibility\Controllers\GetPeopleCalculatorController;
use App\Calculators\Enums\CalculatorType as EnumsCalculatorType;
use App\Models\Application\Application;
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

    $person = Person::factory()
        ->for($this->application)
        ->createOne();

    $person2 = Person::factory()
        ->for($this->application)
        ->createOne();

    $calculator = Calculator::factory()
        ->for(Application::factory())
        ->create([
            'type' => EnumsCalculatorType::StatementOfPosition,
        ]);

    $calculator2 = Calculator::factory()
        ->for(Application::factory())
        ->create([
            'type' => EnumsCalculatorType::StatementOfPosition,
        ]);

    $calculator->people()->attach($person);
    $calculator2->people()->attach($person2);
});

describe(GetPeopleCalculatorController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.forms.feasibility.people', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('it returns people calculators with default pagination', function () {
        getJson(route('api.v2.applications.forms.feasibility.people', [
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

    it('it returns people calculators with custom pagination', function () {
        getJson(route('api.v2.applications.forms.feasibility.people', [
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

    it('it returns only people calculators with calculators attach', function () {
        Person::factory()
            ->for($this->application)
            ->createOne();

        getJson(route('api.v2.applications.forms.feasibility.people', [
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

    it('it returns only people calculators without scorecard with indexes reset', function () {
        $person3 = Person::factory()
            ->for($this->application)
            ->createOne([
                'created_at' => now()->subWeek(),
            ]);

        $calculator3 = Calculator::factory()
            ->for(Application::factory())
            ->create([
                'type' => EnumsCalculatorType::FinancialScorecard,
            ]);

        $calculator3->people()->attach($person3);

        $calculator4 = Calculator::factory()
            ->for(Application::factory())
            ->create([
                'type' => EnumsCalculatorType::BusinessActivityStatement,
            ]);
        $calculator4->people()->attach($person3);

        getJson(route('api.v2.applications.forms.feasibility.people', [
            'application' => $this->application->guid,
            'page' => 1,
            'per_page' => 25,
        ]))
            ->assertOk()
            ->tap(function ($response) use ($person3) {
                expect($response->json('data'))
                    ->toHaveCount(3)
                    ->{2}->person->id->toBe($person3->id)
                    ->{2}->calculators->{0}->type->toBe(EnumsCalculatorType::BusinessActivityStatement->value);

                expect($response->json('meta'))
                    ->current_page->toEqual(1)
                    ->per_page->toEqual(25)
                    ->total->toEqual(3);
            });
    });
});
