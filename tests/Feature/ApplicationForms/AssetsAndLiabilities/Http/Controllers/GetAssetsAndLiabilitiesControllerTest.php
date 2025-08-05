<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns the assets and liabilities index payload', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::motorVehicle(),
        ]))
        ->attachParty($primary)
        ->attachApplication($application);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJsonStructure([
            'household',
            'primary',
            'secondary',
        ])
        ->assertJsonPath(
            'primary.vehicles.rows.0.details1',
            'Motor Vehicle'
        );
});

it('resolves the liabilitys paid out status', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::motorVehicle(),
        ]))
        ->addLiability(
            liability: Liability::factory()->create([
                'to_be_paid_out' => YesNo::No->value,
            ])
        )
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::motorVehicle(),
        ]))
        ->addLiability(
            liability: Liability::factory()->create([
                'to_be_paid_out' => YesNo::Yes->value,
            ])
        )
        ->attachParty($primary)
        ->attachApplication($application);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJsonPath('primary.vehicles.rows.0.toBePaidOut', false)
        ->assertJsonPath('primary.vehicles.rows.1.toBePaidOut', true);
});

it('resolves the orphaned liabilities with assets that have liabilities without duplication', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    AddApplicationPart::make($application)
        ->add($primary = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    FinancialObject::empty()
        ->addAsset(Asset::factory()->vehicleMotor()->create())
        ->addLiability(
            liability: Liability::factory()->carLoan()->create()
        )
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addAsset(Asset::factory()->vehicleMotor()->create())
        ->addLiability(
            liability: Liability::factory()->carLoan()->create()
        )
        ->attachParty($primary)
        ->attachApplication($application);

    FinancialObject::empty()
        ->addLiability(
            liability: Liability::factory()->carLoan()->create()
        )
        ->attachParty($primary)
        ->attachApplication($application);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json('primary.vehicles.rows'))
            ->toHaveCount(3)
            ->{0}->kind->toBe(Kinds\Asset::motorVehicle()->value)
            ->{1}->kind->toBe(Kinds\Asset::motorVehicle()->value)
            ->{2}->kind->toBe(Kinds\Liability::carLoan()->value)
        );
});

it('creates missing liabilities', function () {
    $application = Application::factory()
        ->commercialIndividual()
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ])
        ->refresh();

    Passport::actingAs($actor);

    $application->expenses()->delete();
    $application->liabilities()->delete();

    $application->expenses()->save($expense = Expense::factory()->create([
        'kind_id' => (string) Kinds\Expense::HECSHelp(),
    ]));

    $expense->people()->save($application->people->first());

    getJson(route('api.v2.applications.forms.assets-liabilities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json('primary.otherLiabilities.rows'))
            ->toHaveCount(1)
            ->{0}->kind->toBe(Kinds\Liability::HECSHELP()->value)
        );
});

it('shows missing secured liabilities with flag to show when unmapped', function () {
    $application = Application::factory()
        ->commercialIndividual()
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    Passport::actingAs($actor);

    $application->expenses()->delete();
    $application->liabilities()->delete();

    $application->liabilities()->saveMany([
        Liability::factory()->make([
            'kind_id' => (string) Kinds\Liability::mortgageInvestment(),
        ]),
        Liability::factory()->make([
            'kind_id' => (string) Kinds\Liability::mortgageOwnerOccupied(),
        ]),
        Liability::factory()->make([
            'kind_id' => (string) Kinds\Liability::carLoan(),
        ]),
        Liability::factory()->make([
            'kind_id' => (string) Kinds\Liability::otherAssetLoan(),
        ]),
        Liability::factory()->make([
            'kind_id' => (string) Kinds\Liability::novatedLease(),
        ]),
    ]);

    $application->refresh()
        ->liabilities->each(
            fn (Liability $liability) => $liability->people()->save($application->people->first())
        );

    getJson(route('api.v2.applications.forms.assets-liabilities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json('primary.property.rows'))
            ->toHaveCount(2)
            ->{0}->kind->toBe(Kinds\Liability::mortgageInvestment()->value)
            ->{0}->isUnmappedLiability->toBeTrue()
            ->{1}->kind->toBe(Kinds\Liability::mortgageOwnerOccupied()->value)
            ->{1}->isUnmappedLiability->toBeTrue()

            ->and($response->json('primary.vehicles.rows'))
            ->toHaveCount(3)
            ->{0}->kind->toBe(Kinds\Liability::carLoan()->value)
            ->{0}->isUnmappedLiability->toBeTrue()
            ->{1}->kind->toBe(Kinds\Liability::otherAssetLoan()->value)
            ->{1}->isUnmappedLiability->toBeTrue()
            ->{2}->kind->toBe(Kinds\Liability::novatedLease()->value)
            ->{2}->isUnmappedLiability->toBeTrue()
        );
});

it('will return a flag indicating no assets or liabilities on the application', function () {
    $application = Application::factory()
        ->commercialIndividual()
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    Passport::actingAs($actor);

    $application->expenses()->delete();
    $application->liabilities()->delete();

    getJson(route('api.v2.applications.forms.assets-liabilities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json('primary'))
            ->hasNoAssetsOrLiabilities->toBeTrue()
        );
});
