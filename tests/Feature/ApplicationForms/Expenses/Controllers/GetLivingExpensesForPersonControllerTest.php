<?php

declare(strict_types=1);

use App\ApplicationForms\Expenses\Data\Responses\LivingExpenseData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\LivingExpense;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns living expense data for a person', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->people()->save(
        $person = Person::factory()->create()
    );

    actingAs($actor);

    $person->expenses()->saveMany([
        Expense::factory()
            ->has(LivingExpense::factory()->quarterlyElectricity())
            ->livingExpenses()
            ->create(),
    ]);

    getJson(route('api.v2.applications.forms.people.expenses.living', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->total->value->toBe('1000.00')
                ->electricity->value->toBe('118.94');
        });
});

it('handles no living expenses', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->people()->save(
        $person = Person::factory()->create()
    );

    actingAs($actor);

    getJson(route('api.v2.applications.forms.people.expenses.living', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->total->value->toBe('0.00')
                ->gas->value->toBe('0.00');
        });
});

it('returns a flag to indicate displaying owner occupied expenses for person when conditions met', function (Person $person, bool $hasOwnerOccupiedProperty) {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);
    $application->people()->save($person);
    actingAs($actor);

    getJson(route('api.v2.applications.forms.people.expenses.living', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($hasOwnerOccupiedProperty) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);
            expect($response->json())
                ->displayOwnerOccupiedExpenses->toBe($hasOwnerOccupiedProperty);
        });
})->with([
    'person with asset and relevant living expense' => [
        fn () => Person::factory()
            ->has(
                Asset::factory()->ownerOccupied()
            )
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->ownerOccupiedPropertyMaintenance())
                    ->livingExpenses()
            )
            ->create(),
        true,
    ],
    'person with asset and no living expense' => [
        fn () => Person::factory()
            ->has(
                Asset::factory()->ownerOccupied()
            )
            ->create(),
        true,
    ],
    'person without asset but with living expense' => [
        fn () => Person::factory()
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->ownerOccupiedPropertyMaintenance())
                    ->livingExpenses()
            )
            ->create(),
        true,
    ],
    'person without asset and no living expense' => [
        fn () => Person::factory()->create(),
        false,
    ],
]);

it('returns a flag to indicate displaying investment expenses for person when conditions met', function (Person $person, bool $hasInvestmentProperty) {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);
    $application->people()->save($person);
    actingAs($actor);

    getJson(route('api.v2.applications.forms.people.expenses.living', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($hasInvestmentProperty) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);
            expect($response->json())
                ->displayInvestmentPropertyExpenses->toBe($hasInvestmentProperty);
        });
})->with([
    'person with asset and relevant living expense' => [
        fn () => Person::factory()
            ->has(
                Asset::factory()->investmentProperty()
            )
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->investmentPropertyMaintenance())
                    ->livingExpenses()
            )
            ->create(),
        true,
    ],
    'person with asset and no living expense' => [
        fn () => Person::factory()
            ->has(
                Asset::factory()->investmentProperty()
            )
            ->create(),
        true,
    ],
    'person without asset but with living expense' => [
        fn () => Person::factory()
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->investmentPropertyMaintenance())
                    ->livingExpenses()
            )
            ->create(),
        true,
    ],
    'person without asset and no living expense' => [
        fn () => Person::factory()->create(),
        false,
    ],
]);

it('returns a flag to indicate displaying vehicle expenses for person when conditions met', function (Person $person, bool $hasVehicle) {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);
    $application->people()->save($person);
    actingAs($actor);

    getJson(route('api.v2.applications.forms.people.expenses.living', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($hasVehicle) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);
            expect($response->json())
                ->displayVehicleExpenses->toBe($hasVehicle);
        });
})->with([
    'person with asset and relevant living expense' => [
        fn () => Person::factory()
            ->has(
                Asset::factory()->vehicleMotor()
            )
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->motorVehicleMaintenance())
                    ->livingExpenses()
            )
            ->create(),
        true,
    ],
    'person with asset and no living expense' => [
        fn () => Person::factory()
            ->has(
                Asset::factory()->vehicleMotor()
            )
            ->create(),
        true,
    ],
    'person without asset but with living expense' => [
        fn () => Person::factory()
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->motorVehicleMaintenance())
                    ->livingExpenses()
            )
            ->create(),
        true,
    ],
    'person without asset and no living expense' => [
        fn () => Person::factory()->create(),
        false,
    ],
]);

it('returns a flag to indicate displaying vehicle expenses for application with certain purchase kinds', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->purchases()->save(
        Purchase::factory()
            ->motorVehicle()
            ->create()
    );

    // The person does not have any living expenses, or assets
    $application->people()->save($person = Person::factory()->create());

    actingAs($actor);

    getJson(route('api.v2.applications.forms.people.expenses.living', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response)
            ->toHaveDataStructure(LivingExpenseData::class)
            ->and($response->json())
            ->displayVehicleExpenses->toBeTrue()
        );
});

it('returns a flag to indicate displaying other vehicle expenses for application with certain purchase kinds', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->purchases()->save(
        Purchase::factory()
            ->heavyVehicle()
            ->create()
    );

    // The person does not have any living expenses, or assets
    $application->people()->save($person = Person::factory()->create());

    actingAs($actor);

    getJson(route('api.v2.applications.forms.people.expenses.living', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response)
            ->toHaveDataStructure(LivingExpenseData::class)
            ->and($response->json())
            ->displayOtherVehicleExpenses->toBeTrue()
        );
});

it('returns a flag to indicate displaying other vehicle expenses for person when conditions met', function (Person $person, bool $hasOtherVehicle) {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);
    $application->people()->save($person);
    actingAs($actor);

    getJson(route('api.v2.applications.forms.people.expenses.living', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($hasOtherVehicle) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);
            expect($response->json())
                ->displayOtherVehicleExpenses->toBe($hasOtherVehicle);
        });
})->with([
    'person with asset and relevant living expense' => [
        fn () => Person::factory()
            ->has(
                Asset::factory()->bus()
            )
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->otherVehicleInsurance())
                    ->livingExpenses()
            )
            ->create(),
        true,
    ],
    'person with asset and no living expense' => [
        fn () => Person::factory()
            ->has(
                Asset::factory()->bus()
            )
            ->create(),
        true,
    ],
    'person without asset but with living expense' => [
        fn () => Person::factory()
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->otherVehicleInsurance())
                    ->livingExpenses()
            )
            ->create(),
        true,
    ],
    'person without asset and no living expense' => [
        fn () => Person::factory()->create(),
        false,
    ],
]);

it('returns a flag to indicate displaying dependent expenses for person when conditions met', function (Person $person, bool $hasDependents) {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);
    $application->people()->save($person);
    actingAs($actor);

    getJson(route('api.v2.applications.forms.people.expenses.living', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($hasDependents) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);
            expect($response->json())
                ->displayDependantExpenses->toBe($hasDependents);
        });
})->with([
    'person with dependents and relevant living expense' => [
        fn () => Person::factory()
            ->withDependents(2)
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->publicSchooling())
                    ->livingExpenses()
            )
            ->create(),
        true,
    ],
    'person with dependents and no living expense' => [
        fn () => Person::factory()
            ->withDependents(2)
            ->create(),
        true,
    ],
    'person without dependents but with living expense' => [
        fn () => Person::factory()
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->publicSchooling())
                    ->livingExpenses()
            )
            ->create(),
        true,
    ],
    'person without dependents and no living expense' => [
        fn () => Person::factory()->create(),
        false,
    ],
]);
