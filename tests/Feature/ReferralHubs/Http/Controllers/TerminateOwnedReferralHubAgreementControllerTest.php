<?php

declare(strict_types=1);

use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\ReferralHubs\Http\Controllers\TerminateOwnedReferralHubAgreementController;
use App\ReferralHubs\Mail\TerminateReferralHubAgreement as TerminateOwnedReferralHubAgreementMailable;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\putJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->agreementUser = User::factory()
        ->referralAgreementExecutor()
        ->withDefaultGroup()
        ->active()
        ->create();

    $this->hub = ReferralHub::factory()
        ->open()
        ->create();

    $this->hubAppManager = User::factory()
        ->groupAppManager()->active()
        ->referralAgreementExecutor()
        ->hasAttached($this->hub->group)
        ->active()
        ->create([
            'default_group_id' => $this->hub->group_id,
        ]);

    $this->agreement = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->businessFunding()->percentage(), 'fees')
        ->has(ReferralHubAgreementFee::factory()->commercialAsset()->flatFee(), 'fees')
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->flatFee(), 'fees')
        ->has(ReferralHubAgreementFee::factory()->novatedLease()->flatFee(), 'fees')
        ->has(ReferralHubAgreementFee::factory()->personalLoan()->percentage(), 'fees')
        ->for($this->agreementUser->defaultGroup)
        ->for($this->hub)
        ->create();
});

describe(TerminateOwnedReferralHubAgreementController::class, function () {
    it('authenticates the endpoint', function () {
        putJson(route(
            name: 'api.v2.referral-hubs.owned.agreements.terminate',
            parameters: ['referralHubAgreement' => '123456']
        ))->assertUnauthorized();
    });

    it('shows a validation error if the agreement is not active or pending', function () {
        $this->agreement->update(['terminated_at' => now()]);

        putJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.agreements.terminate',
                parameters: ['referralHubAgreement' => $this->agreement->id],
            ),
            headers: $this->authenticateAs($this->hubAppManager)
        )->assertValidationFields(
            'referralHubAgreement'
        );
    });

    it('allows the user to terminate the agreement and email the affected parties', function () {
        Mail::fake();

        putJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.agreements.terminate',
                parameters: ['referralHubAgreement' => $this->agreement->id],
            ),
            headers: $this->authenticateAs($this->hubAppManager)
        )->assertNoContent();

        Mail::assertQueued(TerminateOwnedReferralHubAgreementMailable::class);
    });
});
