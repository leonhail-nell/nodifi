<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreementTerms;
use App\Models\Application\ReferralHubFee;
use App\ReferralHubs\Http\Controllers\Agreement\ExecuteReferralHubAgreementController;
use App\User;
use Illuminate\Testing\TestResponse;

use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $group = Group::factory()->create();

    $group->users()->saveMany([
        $this->user = User::factory()->groupAppManager()->create([
            'default_group_id' => $group->id,
        ]),
    ]);

    $this->hub = ReferralHub::factory()
        ->open()
        ->has(ReferralHubFee::factory()->businessFunding()->percentage(), 'fees')
        ->has(ReferralHubFee::factory()->commercialAsset()->flatFee(), 'fees')
        ->create();
});

describe(ExecuteReferralHubAgreementController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route(
            name: 'api.v2.referral-hubs.agreement.execute',
            parameters: ['referralHub' => '123456']
        ))->assertUnauthorized();
    });

    it('fail authorization when user isn\'t a principal', function () {
        postJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.execute',
                parameters: [
                    'referralHub' => $this->hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertNotFound();
    });

    it('creates and executes a referral hub agreement', function () {
        ReferralHubAgreementTerms::factory()->available()->create();

        postJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.execute',
                parameters: [
                    'referralHub' => $this->hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response->json('agreement'))->not()->toBeNull());
    });

    it('creates related agreement fees', function () {
        ReferralHubAgreementTerms::factory()->available()->create();

        postJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.execute',
                parameters: [
                    'referralHub' => $this->hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response->json('agreement.fees'))->toHaveCount(2));
    });
});
