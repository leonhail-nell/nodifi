<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($this->actor);

    $this->expense = Expense::factory()->for($this->application)->create();
});

it('fails if the expense is not a valid kind', function () {
    $this->expense->update([
        'kind_id' => Kinds\Expense::livingExpenses()->value,
    ]);

    deleteJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.destroy', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'expense'
        );
});

it('deletes an accommodation expense', function () {
    deleteJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.destroy', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
    )
        ->assertNoContent();

    expect($this->expense->fresh())->toBeNull();
    expect($this->application->expenses()->count())->toBe(0);
});

it('does not remove the occupancy if it exists', function () {
    $occupancy = Occupancy::factory()->withAddress()->create();

    $person = Person::factory()->for($this->application)->create();
    $occupancy->person()->associate($person)->save();
    $this->expense->people()->save($person);
    $this->expense->address()->associate($occupancy->address)->save();

    deleteJson(
        uri: route('api.v2.applications.forms.expenses.accommodation.destroy', [
            'application' => $this->application->guid,
            'expense' => $this->expense->id,
        ]),
    )
        ->assertNoContent();

    expect($this->expense->fresh())->toBeNull();
    expect($this->application->expenses()->count())->toBe(0);
    expect($occupancy->fresh())->not()->toBeNull();
    expect($occupancy->address->fresh())->not()->toBeNull();
});
