<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\ReferralHubs\Http\Controllers\GetOwnedReferralHubAgreementsController;
use App\User;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetOwnedReferralHubAgreementsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.referral-hubs.owned.agreements'))->assertUnauthorized();
    });

    it('throws if the user does not have a default group', function () {
        $this->resolveActor('group_app_manager')->update([
            'default_group_id' => null,
        ]);

        getJson(
            uri: route('api.v2.referral-hubs.owned.agreements'),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )->assertServerError();
    });

    it('returns a list of agreements for the owned hub', function () {
        $groupAppManager = $this->resolveActor('group_app_manager');
        $terms = ReferralHubAgreementTerms::factory()->create();

        $hub = ReferralHub::factory()->create([
            'group_id' => $groupAppManager->defaultGroup->id,
        ]);

        $otherGroup = Group::factory()->create();
        $otherGroupPrincipal = User::factory()->create([
            'default_group_id' => $otherGroup->id,
        ]);

        ReferralHubAgreement::create([
            'referral_hub_id' => $hub->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'group_id' => $otherGroup->id,
            'created_by_id' => $otherGroupPrincipal->id,
            'created_at' => Date::now(),
            'executed_by_id' => $otherGroupPrincipal->id,
            'executed_at' => Date::now(),
        ]);

        getJson(
            uri: route('api.v2.referral-hubs.owned.agreements'),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toHaveCount(1));
    });
});
