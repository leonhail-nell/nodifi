<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\IncomeSituation;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

it('deletes an income', function () {
    actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    $income = Income::factory()
        ->currentPaygEmployment()
        ->for($application)
        ->hasAttached($person = Person::factory()
            ->for($application)
            ->create())
        ->create();

    deleteJson(route('api.v2.applications.forms.incomes.people.incomes.destroy', [
        'application' => $application->guid,
        'person' => $person->id,
        'income' => $income->id,
    ]))->assertNoContent();

    expect($application->refresh()->incomes)->toBeEmpty();
});

it('sets the secondary income with the earliest start date as the current income if the existing current income is deleted', function () {
    actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    $income = Income::factory()
        ->currentPaygEmployment()
        ->for($application)
        ->hasAttached($person = Person::factory()
            ->for($application)
            ->create())
        ->create([
            'income_situation' => IncomeSituation::current(),
        ]);

    Income::factory()
        ->currentPaygEmployment()
        ->for($application)
        ->hasAttached($person)
        ->create([
            'start_date' => now()->subMonths(3),
            'income_situation' => IncomeSituation::secondary(),
        ]);

    $nextIncome = Income::factory()
        ->currentPaygEmployment()
        ->for($application)
        ->hasAttached($person)
        ->create([
            'start_date' => now()->subMonths(6),
            'income_situation' => IncomeSituation::secondary(),
        ]);

    deleteJson(route('api.v2.applications.forms.incomes.people.incomes.destroy', [
        'application' => $application->guid,
        'person' => $person->id,
        'income' => $income->id,
    ]))->assertNoContent();

    expect($nextIncome->refresh())
        ->income_situation->toBe(IncomeSituation::current()->value);
});

it('will not set a new current income if no secondary income exists when the current income is deleted', function () {
    actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->create([
        'owner_user_id' => $actor->id,
    ]);

    $income = Income::factory()
        ->currentPaygEmployment()
        ->for($application)
        ->hasAttached($person = Person::factory()
            ->for($application)
            ->create())
        ->create([
            'income_situation' => IncomeSituation::current(),
        ]);

    $nextIncome = Income::factory()
        ->previousPaygEmployment()
        ->for($application)
        ->hasAttached($person)
        ->create();

    deleteJson(route('api.v2.applications.forms.incomes.people.incomes.destroy', [
        'application' => $application->guid,
        'person' => $person->id,
        'income' => $income->id,
    ]))->assertNoContent();

    expect($nextIncome->refresh())
        ->income_situation->toBe(IncomeSituation::previous()->value);
});
