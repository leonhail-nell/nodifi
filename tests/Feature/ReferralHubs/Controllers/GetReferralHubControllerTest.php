<?php

declare(strict_types=1);

use App\Models\Application\ReferralHub;
use App\ReferralHubs\Controllers\GetReferralHubController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetReferralHubController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.referral-hubs.show', ['referralHub' => '123456']))->assertUnauthorized();
    });

    it('returns a referral hub', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->createMany(3)
            ->first();

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.show',
                parameters: [
                    'referralHub' => $hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)->assertJsonPath('id', $hub->id)
            );
    });
});
