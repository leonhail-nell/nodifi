<?php

declare(strict_types=1);

use App\ApplicationForms\Expenses\Data\Responses\LivingExpenseData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\LivingExpense;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns living expense data', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    actingAs($actor);

    $application->expenses()->saveMany([
        Expense::factory()->mortgageOwner()->create(),
        Expense::factory()->renterAgent()->create(),
        Expense::factory()
            ->has(LivingExpense::factory()->quarterlyElectricity())
            ->livingExpenses()
            ->create(),
    ]);

    getJson(route('api.v2.applications.forms.expenses.living', [
        'application' => $application->guid,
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
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    actingAs($actor);

    getJson(route('api.v2.applications.forms.expenses.living', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->total->value->toBe('0.00')
                ->gas->value->toBe('0.00');
        });
});

it('returns a flag to indicate displaying owner occupied expenses when conditions met', function (Application $application, bool $hasOwnerOccupiedProperty) {
    actingAs($this->resolveActor('user'));

    getJson(route('api.v2.applications.forms.expenses.living', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($hasOwnerOccupiedProperty) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->displayOwnerOccupiedExpenses->toBe($hasOwnerOccupiedProperty);
        });
})->with([
    'application with an asset existing and a relevant living expense already entered' => [
        fn () => Application::factory()
            ->consumerIndividual()
            ->for($this->resolveActor('user'), 'owner')
            ->hasAssets(
                $asset = Asset::factory()->ownerOccupied()->createOne(),
            )
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->ownerOccupiedPropertyMaintenance())
                    ->livingExpenses(),
            )->afterCreating(
                fn (Application $application) => $asset->people()->sync($application->primaryApplicant())
            )
            ->create(),
        true,
    ],
    'application with an asset existing and with no living expense already entered' => [
        fn () => Application::factory()
            ->consumerIndividual()
            ->hasAssets(
                $asset = Asset::factory()->ownerOccupied()->createOne(),
            )
            ->afterCreating(
                fn (Application $application) => $asset->people()->sync($application->primaryApplicant())
            )
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing but with living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->ownerOccupiedPropertyMaintenance())
                    ->livingExpenses()
            )
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing and with no living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        false,
    ],
]);

it('returns a flag to indicate displaying investment expenses when conditions met', function (Application $application, bool $hasInvestmentProperty) {
    actingAs($this->resolveActor('user'));

    getJson(route('api.v2.applications.forms.expenses.living', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($hasInvestmentProperty) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->displayInvestmentPropertyExpenses->toBe($hasInvestmentProperty);
        });
})->with([
    'application with an asset existing and a relevant living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->for($this->resolveActor('user'), 'owner')
            ->has(
                Asset::factory()->investmentProperty(),
            )
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->investmentPropertyMaintenance())
                    ->livingExpenses(),
            )
            ->create(),
        true,
    ],
    'application with an asset existing and with no living expense already entered' => [
        fn () => Application::factory()
            ->consumerIndividual()
            ->hasAssets(
                $asset = Asset::factory()->investmentProperty()->createOne(),
            )
            ->afterCreating(
                fn (Application $application) => $asset->people()->sync($application->primaryApplicant())
            )
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing but with living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->investmentPropertyMaintenance())
                    ->livingExpenses()
            )
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing and with no living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        false,
    ],
]);

it('returns a flag to indicate displaying vehicle expenses when conditions met', function (Application $application, bool $hasVehicle) {
    actingAs($this->resolveActor('user'));

    getJson(route('api.v2.applications.forms.expenses.living', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($hasVehicle) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->displayVehicleExpenses->toBe($hasVehicle);
        });
})->with([
    'application with an asset existing and a relevant living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->for($this->resolveActor('user'), 'owner')
            ->has(
                Asset::factory()->vehicleMotor(),
            )
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->motorVehicleMaintenance())
                    ->livingExpenses(),
            )
            ->create(),
        true,
    ],
    'application with an asset existing and with no living expense already entered' => [
        fn () => Application::factory()
            ->consumerIndividual()
            ->hasAssets(
                $asset = Asset::factory()->vehicleMotor()->createOne(),
            )
            ->afterCreating(
                fn (Application $application) => $asset->people()->sync($application->primaryApplicant())
            )
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing but with living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->motorVehicleMaintenance())
                    ->livingExpenses()
            )
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing and with no living expense already entered but has motorvehicle purchase' => [
        fn () => Application::factory()
            ->withLoan()
            ->has(Purchase::factory()->motorVehicle())
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing and with no living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        false,
    ],
]);

it('returns a flag to indicate displaying other vehicle expenses when conditions met', function (Application $application, bool $hasVehicle) {
    actingAs($this->resolveActor('user'));

    getJson(route('api.v2.applications.forms.expenses.living', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($hasVehicle) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->displayOtherVehicleExpenses->toBe($hasVehicle);
        });
})->with([
    'application with an asset existing and a relevant living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->for($this->resolveActor('user'), 'owner')
            ->has(
                Asset::factory()->bus(),
            )
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->otherVehicleInsurance())
                    ->livingExpenses(),
            )
            ->create(),
        true,
    ],
    'application with an asset existing and with no living expense already entered' => [
        fn () => Application::factory()
            ->consumerIndividual()
            ->hasAssets(
                $asset = Asset::factory()->bus()->createOne(),
            )
            ->afterCreating(
                fn (Application $application) => $asset->people()->sync($application->primaryApplicant())
            )
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing but with living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->otherVehicleInsurance())
                    ->livingExpenses()
            )
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing and with no living expense already entered but has heavy vehicle purchase' => [
        fn () => Application::factory()
            ->withLoan()
            ->has(Purchase::factory()->heavyVehicle())
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing and with no living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        false,
    ],
]);

it('returns a flag to indicate displaying dependent expenses when conditions met', function (Application $application, bool $hasDependents) {
    actingAs($this->resolveActor('user'));

    getJson(route('api.v2.applications.forms.expenses.living', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($hasDependents) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->displayDependantExpenses->toBe($hasDependents);
        });
})->with([
    'application with an asset existing and a relevant living expense already entered' => [
        fn () => Application::factory()
            ->commercialIndividual()
            ->hasPeople($person = Person::factory()->secondaryPerson()->withDependents(2)->create())
            ->hasParts($part = Part::factory()->nonBorrowingSpouse()->create())
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->publicSchooling())
                    ->livingExpenses(),
            )->afterCreating(function (Application $application) use ($part, $person) {
                $person->application()->associate($application)->save();
                $part->application()->associate($application)->save();
                $part->parent()->associate($application->loan);
                $part->child()->associate($person);
                $part->save();
            })
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application with an asset existing and with no living expense already entered' => [
        fn () => Application::factory()
            ->commercialIndividual()
            ->hasPeople($person = Person::factory()->secondaryPerson()->withDependents(2)->create())
            ->hasParts($part = Part::factory()->nonBorrowingSpouse()->create())
            ->afterCreating(function (Application $application) use ($part, $person) {
                $person->application()->associate($application)->save();
                $part->application()->associate($application);
                $part->parent()->associate($application->loan);
                $part->child()->associate($person);
                $part->save();
            })
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing but with living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->has(
                Expense::factory()
                    ->has(LivingExpense::factory()->publicSchooling())
                    ->livingExpenses()
            )
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        true,
    ],
    'application without asset existing and with no living expense already entered' => [
        fn () => Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]),
        false,
    ],
]);
