<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Applications;

use App\Http\Controllers\Api\Application\GetApplicationsController;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetApplicationsController::class, function () {
    it('authorises the endpoint', function () {
        getJson(
            uri: route('api.v2.applications.index'),
        )->assertUnauthorized();
    });

    it('returns data', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $response = getJson(
            uri: route('api.v2.applications.index', [
                'type' => 'drafts',
            ]),
            headers: $this->authenticateAsActor(),
        )->assertOk();

        expect($response->json())
            ->meta->total->toBe(1);
    });
});
