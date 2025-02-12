<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

it('deletes a facility', function () {
    Passport::actingAs($user = test()->resolveActor('user'));

    $entity = CommercialScenarioEntity::factory()
        ->for(Business::factory())
        ->for(CommercialScenario::factory()
            ->for(Application::factory()->owned($user))
        )
        ->withFacility()
        ->withFacility()
        ->create();

    deleteJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.facilities.destroy', [
        'application' => $entity->commercialScenario->application->guid,
        'commercialScenario' => $entity->commercialScenario->id,
        'commercialScenarioEntity' => $entity->id,
        'commercialScenarioFacility' => $entity->commercialScenarioFacilities->first()->id,
    ]))
        ->assertNoContent();

    expect($entity->refresh()->commercialScenarioFacilities->count())->toBeOne();
    expect($entity->refresh()->commercialScenarioFacilities->first()->key)->toBe('F1');
});
