<?php

declare(strict_types=1);

use App\Models\Application\ReferralHub;
use App\ReferralHubs\Http\Controllers\ToggleOwnedReferralHubAvailabilityController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(ToggleOwnedReferralHubAvailabilityController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.referral-hubs.owned.toggle-availability'))->assertUnauthorized();
    });

    it('toggles the availability of the owned referral hub', function () {
        ReferralHub::factory()->open()->create([
            'group_id' => $this->resolveActor('group_app_manager')->default_group_id,
        ]);

        postJson(
            uri: route('api.v2.referral-hubs.owned.toggle-availability'),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)->assertJsonPath('available', false)
            );
    });
});
