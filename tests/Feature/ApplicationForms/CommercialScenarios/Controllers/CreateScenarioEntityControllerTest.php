<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\CreateScenarioEntityController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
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
        ->withEntity()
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
                    ->business->id->toBe($business)
                    ->existingAmountFinanced->value->toBe('0.00')
                    ->existingMonthlyRepayment->value->toBe('0.00')
                    ->proposedAmountFinanced->value->toBe('0.00')
                    ->proposedMonthlyRepayment->value->toBe('0.00')
                    ->existingFacilities->toEqualCanonicalizing([])
                    ->proposedFacilities->toEqualCanonicalizing([]);
            });

        expect(CommercialScenarioEntity::count())->toBe(3);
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

    it('fails if the business is missing', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: []
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId');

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
                    ->business->id->toBe($business->id)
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
