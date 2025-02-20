<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\IncomeSituation;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

it('deletes an income', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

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

it('sets the next available income as the current income after deletion', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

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
        ->currentPaygEmployment()
        ->for($application)
        ->hasAttached($person)
        ->create([
            'income_situation' => IncomeSituation::secondary(),
        ]);

    deleteJson(route('api.v2.applications.forms.incomes.people.incomes.destroy', [
        'application' => $application->guid,
        'person' => $person->id,
        'income' => $income->id,
    ]))->assertNoContent();

    $updatedIncome = $person->refresh()->incomes()->first();

    expect($updatedIncome)
        ->id->toBe($nextIncome->id)
        ->and($updatedIncome)
        ->income_situation->toBe(IncomeSituation::current()->value);
});
