<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Http\Controllers\Agreement\SendReferralHubAgreementController;
use App\ReferralHubs\Mail\SendReferralHubAgreement as SendReferralHubAgreementMailable;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(SendReferralHubAgreementController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route(
            name: 'api.v2.referral-hubs.agreement.send',
            parameters: ['referralHub' => '123456']
        ))->assertUnauthorized();
    });

    it('returns terms when no agreement exists', function () {
        Mail::fake();

        $hub = ReferralHub::factory()
            ->open()
            ->create();

        $group = Group::factory()->create();

        $group->users()->saveMany([
            $this->user = User::factory()->groupAppManager()->active()->create([
                'default_group_id' => $group->id,
            ]),
        ]);

        postJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.send',
                parameters: [
                    'referralHub' => $hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertNoContent();

        Mail::assertQueued(SendReferralHubAgreementMailable::class);
    });
});
