<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

it('deletes an income', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->withFinancialObjectsWithoutRelatedKinds()->create([
        'owner_user_id' => $actor->id,
    ]);

    $income = $application->incomes->first();

    deleteJson(route('api.v2.applications.forms.incomes.income.destroy', [
        'application' => $application->guid,
        'income' => $income->id,
    ]))->assertNoContent();

    expect($application->refresh()->incomes)->toBeEmpty();
});
