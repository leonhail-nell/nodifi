<?php

declare(strict_types=1);

use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubsAgreements;
use App\Models\Application\ReferralHubsAgreementTerms;
use App\ReferralHubs\Controllers\Agreement\GetReferralHubAgreementController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetReferralHubAgreementController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route(
            name: 'api.v2.referral-hubs.agreement.show',
            parameters: ['referralHub' => '123456']
        ))->assertUnauthorized();
    });

    it('returns terms when no agreement exists', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->create();

        $terms = ReferralHubsAgreementTerms::factory()
            ->available()
            ->create();

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.show',
                parameters: [
                    'referralHub' => $hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->assertJsonMissingPath('agreement')
                ->assertJsonPath('terms.name', $terms->name)
            );
    });

    it('returns the agreement', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->create();

        $terms = ReferralHubsAgreementTerms::factory()
            ->available()
            ->create();

        ReferralHubsAgreements::factory()->create([
            'referral_hub_id' => $hub->id,
            'group_id' => $this->resolveActor('user')->defaultGroup->id,
            'referral_hub_agreement_terms_id' => $terms->id,
        ]);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.show',
                parameters: [
                    'referralHub' => $hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('agreement'))->not->toBeNull());
    });
});
