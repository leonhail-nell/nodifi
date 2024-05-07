<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Application\ArchiveApplicationController;
use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);
});

describe(ArchiveApplicationController::class, function () {
    it('authorises the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        patchJson(route('api.v2.applications.archive', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('soft deletes the application', function () {
        patchJson(route('api.v2.applications.archive', [
            'application' => $this->application->guid,
        ]))->assertNoContent();

        expect($this->application->refresh())
            ->archived_at->not->toBeNull();
    });
});
