<?php

declare(strict_types=1);

use App\Enums\Applications\ApplicationList;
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
                'type' => ApplicationList::Drafts->value,
            ]),
            headers: $this->authenticateAsActor(),
        )->assertOk();

        expect($response->json())
            ->meta->total->toBe(1);
    });

    it('will ignore archived commercial lending applications', function () {
        $this->actor = $this->resolveActor('admin');

        $applications = Application::factory()->count(3)->withLoan()->commercialLending()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $applications->first()->update([
            'archived_at' => now(),
        ]);

        $response = getJson(
            uri: route('api.v2.applications.index', [
                'type' => ApplicationList::CommercialLending->value,
            ]),
            headers: $this->authenticateAsActor(),
        )->assertOk();

        expect($response->json())
            ->meta->total->toBe(2)
            ->and(Application::commercialLending()->whereNotNull('archived_at'))->count()->toBeOne();
    });
});
