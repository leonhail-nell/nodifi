<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\GetAvailableBorrowersForScenarioEntity;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Testing\TestResponse;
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

    $this->business = Business::factory()
        ->for($this->application)
        ->create();

    $this->scenario = CommercialScenario::factory()
        ->for($this->application)
        ->withEntity()
        ->withEntity()
        ->create();

    // The businesses need to be in the role tree for these tests.
    $this->scenario->commercialScenarioEntities
        ->map->business
        ->each(fn ($business) => AddApplicationPart::make($this->application)
            ->add($business)
            ->toLoan()
            ->as(Part::trustee())
            ->save()
        );
});

describe(GetAvailableBorrowersForScenarioEntity::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.forms.commercial-scenarios.available-borrowers', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))->assertForbidden();
    });

    it('lists businesses attached to the role tree that are not already used by an entity on this scenario', function () {
        // Not attached to app.
        Business::factory()->create();

        // Not in role tree.
        Business::factory()->for($this->application)->create();

        // Available.
        $availableBusiness = Business::factory()->for($this->application)->create();
        AddApplicationPart::make($this->application)
            ->add($availableBusiness)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        getJson(route('api.v2.applications.forms.commercial-scenarios.available-borrowers', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))
            ->assertOk()
            ->tap(function ($response) use ($availableBusiness) {
                expect($response->json())
                    ->toHaveCount(1)
                    ->{0}->id->toBe($availableBusiness->id);
            });
    });

    it('lists businesses in alphabetical order', function () {
        // purposely unordered businesses by name
        collect(['C', 'A', 'B'])->each(function (string $letter) {
            $business = Business::factory()->for($this->application)->create(['business_legal_name' => $letter.' Business']);

            AddApplicationPart::make($this->application)
                ->add($business)
                ->as(Kinds\Part::applicant())
                ->toLoan()
                ->save();
        });

        getJson(route('api.v2.applications.forms.commercial-scenarios.available-borrowers', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json('0.name'))->toBe('A Business')
                    ->and($response->json('1.name'))->toBe('B Business')
                    ->and($response->json('2.name'))->toBe('C Business');
            });
    });

    it('only includes individuals if they are root nodes or applicants', function () {
        AddApplicationPart::make($this->application)
            ->add(Person::factory()->for($this->application)
                ->soleTrader()
                ->create([
                    'first_name' => 'Z',
                    'middle_name' => null,
                    'last_name' => 'Person',
                ]))
            ->asPrimaryApplicant()
            ->toLoan()
            ->save();

        // purposely unordered businesses and people by name
        collect(['C', 'A', 'B'])->each(function (string $letter) {
            $business = Business::factory()->for($this->application)->create(['business_legal_name' => $letter.' Business']);
            $person = Person::factory()->for($this->application)->create(['first_name' => $letter.' Person', 'middle_name' => null, 'last_name' => 'Z']);

            AddApplicationPart::make($this->application)
                ->add($business)
                ->as(Kinds\Part::specialPurposeVehicle())
                ->toLoan()
                ->save();

            AddApplicationPart::make($this->application)
                ->add($person)
                ->as(Kinds\Part::beneficialOwner())
                ->to($business)
                ->save();
        });

        getJson(route('api.v2.applications.forms.commercial-scenarios.available-borrowers', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json())
                    ->toHaveCount(4)
                    ->and($response->json('0.name'))->toBe('A Business')
                    ->and($response->json('1.name'))->toBe('B Business')
                    ->and($response->json('2.name'))->toBe('C Business')
                    ->and($response->json('3.name'))->toBe('Z Person');
            });
    });

    it('lists include individuals with businesses while excluding those already used by an entity on this scenario', function () {
        $person = Person::factory()->for($this->application)
            ->soleTrader()
            ->create([
                'first_name' => 'Ultimate Person',
                'middle_name' => null,
                'last_name' => 'Z',
            ]);

        AddApplicationPart::make($this->application)
            ->add($person)
            ->as(Kinds\Part::applicant())
            ->toLoan()
            ->save();

        CommercialScenarioEntity::factory()
            ->for($this->scenario)
            ->for($person)
            ->create();

        // purposely unordered businesses and people by name
        collect(['C', 'A', 'B'])->each(function (string $letter) {
            $business = Business::factory()->for($this->application)->create(['business_legal_name' => $letter.' Business']);
            $person = Person::factory()->for($this->application)->create(['first_name' => $letter.' Person', 'middle_name' => null, 'last_name' => 'Z']);

            AddApplicationPart::make($this->application)
                ->add($business)
                ->as(Kinds\Part::specialPurposeVehicle())
                ->toLoan()
                ->save();

            AddApplicationPart::make($this->application)
                ->add($person)
                ->as(Kinds\Part::specialPurposeVehicle())
                ->toLoan()
                ->save();
        });

        getJson(route('api.v2.applications.forms.commercial-scenarios.available-borrowers', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json('0.name'))->toBe('A Business')
                    ->and($response->json('1.name'))->toBe('A Person Z')
                    ->and($response->json('2.name'))->toBe('B Business')
                    ->and($response->json('3.name'))->toBe('B Person Z')
                    ->and($response->json('4.name'))->toBe('C Business')
                    ->and($response->json('5.name'))->toBe('C Person Z');
            });
    });
});
