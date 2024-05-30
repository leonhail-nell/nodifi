<?php

declare(strict_types=1);

use App\Models\Application\ReferralHub;
use App\ReferralHubs\Controllers\GetOwnedReferralHubController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetOwnedReferralHubController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.referral-hubs.owned.show'))->assertUnauthorized();
    });

    it('returns the owned referral hub', function () {
        $hub = ReferralHub::factory()->open()->create([
            'group_id' => $this->resolveActor('group_app_manager')->default_group_id,
        ]);

        getJson(
            uri: route('api.v2.referral-hubs.owned.show'),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)->assertJsonPath('id', $hub->id));
    });
});
