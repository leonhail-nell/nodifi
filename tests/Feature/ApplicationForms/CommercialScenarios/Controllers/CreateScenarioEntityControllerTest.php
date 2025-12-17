<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\CreateScenarioEntityController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);

    $this->scenario = CommercialScenario::factory()
        ->for($this->application)
        ->withEntity()
        ->withPersonEntity()
        ->create();
});

describe(CreateScenarioEntityController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        postJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))->assertForbidden();
    });

    it('creates an empty scenario entity', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => $business = Business::factory()
                    ->for($this->application)
                    ->create()->id,
            ]
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) use ($business) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->borrower->id->toBe($business)
                    ->existingAmountFinanced->value->toBe('0.00')
                    ->existingMonthlyRepayment->value->toBe('0.00')
                    ->proposedAmountFinanced->value->toBe('0.00')
                    ->proposedMonthlyRepayment->value->toBe('0.00')
                    ->existingFacilities->toEqualCanonicalizing([])
                    ->proposedFacilities->toEqualCanonicalizing([]);
            });

        expect(CommercialScenarioEntity::count())->toBe(3);
    });

    it('creates an empty scenario entity for a person on the part tree', function () {
        AddApplicationPart::make($this->application)
            ->add(
                $person = Person::factory()
                    ->for($this->application)
                    ->create()
            )
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'personId' => $person->id,
            ]
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) use ($person) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->borrower->id->toBe($person->id)
                    ->existingAmountFinanced->value->toBe('0.00')
                    ->existingMonthlyRepayment->value->toBe('0.00')
                    ->proposedAmountFinanced->value->toBe('0.00')
                    ->proposedMonthlyRepayment->value->toBe('0.00')
                    ->existingFacilities->toEqualCanonicalizing([])
                    ->proposedFacilities->toEqualCanonicalizing([]);
            });

        expect(CommercialScenarioEntity::count())->toBe(3);
    });

    it('fails to create against a person who is not a root node on the application', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'personId' => Person::factory()
                    ->for($this->application)
                    ->create()->id,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('personId');
    });

    it('fails if the business isnt for the application', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => Business::factory()->create()->id,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('fails if the person isnt for the application', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'personId' => Person::factory()->create()->id,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('personId');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('fails if the business already has an entity for this scenario', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => $this->scenario->commercialScenarioEntities->first()->business->id,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('fails if the person already has an entity for this scenario', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'personId' => $this->scenario->commercialScenarioEntities->filter->person->first()->id,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('personId');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('fails if the business is invalid', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => '1234',
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('fails if the business or person id is missing', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: []
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId', 'personId');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('fails if both ids are provided', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'personId' => Person::factory()
                    ->for($this->application)
                    ->create()->id,
                'businessId' => Business::factory()
                    ->for($this->application)
                    ->create()->id,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId', 'personId');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('creates a scenario entity for a business with previously deleted scenario entities', function () {
        $entity = $this->scenario->commercialScenarioEntities->first();

        $business = $entity->business;

        $entity->delete();

        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => $business->id,
            ]
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) use ($business) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->borrower->id->toBe($business->id)
                    ->existingAmountFinanced->value->toBe('0.00')
                    ->existingMonthlyRepayment->value->toBe('0.00')
                    ->proposedAmountFinanced->value->toBe('0.00')
                    ->proposedMonthlyRepayment->value->toBe('0.00')
                    ->existingFacilities->toEqualCanonicalizing([])
                    ->proposedFacilities->toEqualCanonicalizing([]);
            });

        expect(CommercialScenarioEntity::count())->toBe(2);
    });
});
