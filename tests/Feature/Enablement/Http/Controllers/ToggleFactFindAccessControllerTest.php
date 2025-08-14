<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\ToggleFactFindAccessController;
use App\Features\ClientPortal;
use App\Models\Application\Application;
use App\User;
use Laravel\Passport\Passport;
use Laravel\Pennant\Feature;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(ToggleFactFindAccessController::class, function () {
    beforeEach(function () {
        Feature::define(ClientPortal::class, true);

        $this->application = Application::factory()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
            'fact_find_locked' => true,
        ]);
    });

    it('prevents access for an unauthenticated user', function () {
        patchJson(route('api.v2.applications.enablement.client-portal.toggle-fact-find-access', [
            'application' => $this->application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents access when ClientPortal feature is inactive', function () {
        Feature::define(ClientPortal::class, false);

        Passport::actingAs($this->actor);

        patchJson(route('api.v2.applications.enablement.client-portal.toggle-fact-find-access', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('prevents access for a user without update permissions for the application', function () {
        $unauthorizedUser = User::factory()->active()->create();
        Passport::actingAs($unauthorizedUser);

        patchJson(route('api.v2.applications.enablement.client-portal.toggle-fact-find-access', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('allows application fact find access state to be toggled by an authorised user', function () {
        Passport::actingAs($this->actor);

        patchJson(route('api.v2.applications.enablement.client-portal.toggle-fact-find-access', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->factFindLocked->toBe(false)
            );
    });
});
