<?php

declare(strict_types=1);

use App\ClientPortal\Data\Responses\ClientPortalConfigurationData;
use App\ClientPortal\Http\Controllers\GetClientPortalConfigurationController;
use App\Features\ClientPortal;
use App\Models\Application\Application;
use App\User;
use Laravel\Passport\Passport;
use Laravel\Pennant\Feature;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetClientPortalConfigurationController::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->consumerJoint()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);

        $this->person = $this->application->peopleOnPartTree()->first();
    });

    it('authorises the endpoint', function () {
        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertUnauthorized();
    });

    it('prevents access when user cannot access the application', function () {
        $unauthorizedUser = User::factory()->active()->create();

        Passport::actingAs($unauthorizedUser);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertForbidden();
    });

    it('prevents access when ClientPortal feature is inactive', function () {
        Feature::define(ClientPortal::class, false);

        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertForbidden();
    });

    it('returns 404 when person does not exist', function () {
        Feature::define(ClientPortal::class, true);

        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => 99999,
        ]))->assertNotFound();
    });

    it('returns 404 when application does not exist', function () {
        Feature::define(ClientPortal::class, true);

        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => 'non-existent-guid',
            'person' => $this->person->id,
        ]))->assertNotFound();
    });

    it('returns configuration with correct data structure', function () {
        Feature::define(ClientPortal::class, true);

        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))
            ->assertOk()
            ->assertJsonStructure(
                ClientPortalConfigurationData::structure()
            );
    });

    it('returns fact find enabled as true when person has fact find enabled', function () {
        Feature::define(ClientPortal::class, true);

        $user = User::factory()->customer()->active()->create([
            'email' => $this->person->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        $this->application->users()->attach($user, [
            'person_id' => $this->person->id,
            'fact_find_enabled' => true,
        ]);

        Passport::actingAs($this->actor);

        $response = getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertOk();

        expect($response->json('factFindEnabled'))->toBeTrue();
    });

    it('works with different people from the same application', function () {
        Feature::define(ClientPortal::class, true);

        $secondPerson = $this->application->peopleOnPartTree()->skip(1)->first();

        $secondUser = User::factory()->customer()->active()->create([
            'email' => $secondPerson->email,
            'default_group_id' => $this->actor->defaultGroup->id,
        ]);

        $this->application->users()->attach($secondUser, [
            'person_id' => $secondPerson->id,
            'fact_find_enabled' => true,
        ]);

        Passport::actingAs($this->actor);

        // First person - fact find disabled (no user attached)
        $firstResponse = getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertOk();

        // Second person - fact find enabled
        $secondResponse = getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $secondPerson->id,
        ]))->assertOk();

        expect($firstResponse->json('factFindEnabled'))->toBeFalse();
        expect($secondResponse->json('factFindEnabled'))->toBeTrue();
    });

    it('prevents access to person from different application', function () {
        Feature::define(ClientPortal::class, true);

        $otherApplication = Application::factory()->consumerJoint()->create([
            'owner_user_id' => $this->actor->id,
        ]);
        $otherPerson = $otherApplication->peopleOnPartTree()->first();

        Passport::actingAs($this->actor);

        getJson(route('api.v2.applications.enablement.client-portal.configuration', [
            'application' => $this->application->guid,
            'person' => $otherPerson->id,
        ]))->assertNotFound();
    });
});
