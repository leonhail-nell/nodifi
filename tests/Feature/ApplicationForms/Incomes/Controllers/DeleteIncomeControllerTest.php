<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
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

    deleteJson(route('api.v2.applications.forms.incomes.applicants.incomes.destroy', [
        'application' => $application->guid,
        'person' => $person->id,
        'income' => $income->id,
    ]))->assertNoContent();

    expect($application->refresh()->incomes)->toBeEmpty();
});
