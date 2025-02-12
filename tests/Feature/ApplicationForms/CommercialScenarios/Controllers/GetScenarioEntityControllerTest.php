<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\CreateScenarioController;
use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioEntityData;
use App\Enums\CommercialLending\FacilityType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\CommercialScenarioSecurity;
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

    $this->scenario = CommercialScenario::factory()
        ->for($this->application)
        ->withEntity()
        ->withEntity()
        ->create();

    $this->entity = $this->scenario->commercialScenarioEntities->first();
});

describe(CreateScenarioController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.show', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
            'commercialScenarioEntity' => $this->entity->id,
        ]))->assertForbidden();
    });

    it('fetches the right thing', function () {
        getJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.show', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
            'commercialScenarioEntity' => $this->entity->id,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())->id->toBe($this->entity->id);
                expect($response)->toHaveDataStructure(CommercialScenarioEntityData::class);
            });
    });

    it('returns securities in order of creation', function () {
        $this->travelTo('2024-01-01');

        Passport::actingAs($user = test()->resolveActor('user'));

        $entity = CommercialScenarioEntity::factory()
            ->for(Business::factory())
            ->for(CommercialScenario::factory()
                ->for(Application::factory()->owned($user))
            )
            ->withFacility()
            ->create();

        $facility = $entity->commercialScenarioFacilities->first();
        $facility->update([
            'type' => FacilityType::ExistingToBeUpdated,
        ]);

        $this->travelTo('2024-01-03');

        $facility->commercialScenarioSecurities()->save(
            $security1 = CommercialScenarioSecurity::factory()->make([
                'commercial_scenario_id' => $entity->commercial_scenario_id,
                'id' => 100,
            ]),
        );

        $this->travelTo('2024-01-02');

        $facility->commercialScenarioSecurities()->save(
            $security2 = CommercialScenarioSecurity::factory()->make([
                'commercial_scenario_id' => $entity->commercial_scenario_id,
                'id' => 101,
            ]),
        );

        getJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.show', [
            'application' => $entity->commercialScenario->application->guid,
            'commercialScenario' => $entity->commercialScenario->id,
            'commercialScenarioEntity' => $entity->id,
        ]))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->existingFacilities->{0}->securedBy->{0}->id->toBe($security2->id)
                ->existingFacilities->{0}->securedBy->{1}->id->toBe($security1->id)
                ->proposedFacilities->{0}->securedBy->{0}->id->toBe($security2->id)
                ->proposedFacilities->{0}->securedBy->{1}->id->toBe($security1->id)
            );
    });

    it('returns facilities in order of creation', function () {
        $this->travelTo('2024-01-01');

        Passport::actingAs($user = test()->resolveActor('user'));

        $entity = CommercialScenarioEntity::factory()
            ->for(Business::factory())
            ->for(CommercialScenario::factory()
                ->for(Application::factory()->owned($user))
            )
            ->create();

        $this->travelTo('2024-01-03');

        $entity->commercialScenarioFacilities()->save(
            $facility1 = CommercialScenarioFacility::factory()->make([
                'type' => FacilityType::Existing,
                'id' => 100,
            ]),
        );

        $this->travelTo('2024-01-02');

        $entity->commercialScenarioFacilities()->save(
            $facility2 = CommercialScenarioFacility::factory()->make([
                'type' => FacilityType::Existing,
                'id' => 101,
            ]),
        );

        getJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.show', [
            'application' => $entity->commercialScenario->application->guid,
            'commercialScenario' => $entity->commercialScenario->id,
            'commercialScenarioEntity' => $entity->id,
        ]))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->existingFacilities->{0}->id->toBe($facility2->id)
                ->existingFacilities->{1}->id->toBe($facility1->id)
            );
    });
});
