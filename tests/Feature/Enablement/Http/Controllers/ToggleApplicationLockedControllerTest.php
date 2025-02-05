<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\ToggleApplicationLockedController;
use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(ToggleApplicationLockedController::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->coPilotApplication()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
            'locked' => 1,
        ]);
    });

    it('prevents access for a unauthenticated user', function () {
        patchJson(route('api.v2.applications.enablement.toggle-application-locked', [
            'application' => $this->application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents access for a the referrer of the application', function () {
        Passport::actingAs($this->application->referredBy);

        patchJson(route('api.v2.applications.enablement.toggle-application-locked', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('still prevents access for a the referrer of the application if they are also the owner', function () {
        $this->application->update([
            'owner_user_id' => $this->application->referredBy->id,
        ]);

        Passport::actingAs($this->application->referredBy);

        patchJson(route('api.v2.applications.enablement.toggle-application-locked', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('allows application locked state to be toggled by the owner', function (Application $application, bool $expected) {
        Passport::actingAs($application->owner);

        patchJson(route('api.v2.applications.enablement.toggle-application-locked', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->locked->toBe($expected)
            );
    })->with([
        'when Locked' => [
            fn () => Application::factory()
                ->coPilotApplication()
                ->withOwner()
                ->create([
                    'locked' => 1,
                ]),
            false,
        ],
        'when Unlocked' => [
            fn () => Application::factory()
                ->coPilotApplication()
                ->withOwner()
                ->create([
                    'locked' => 0,
                ]),
            true,
        ],
    ]);
});
