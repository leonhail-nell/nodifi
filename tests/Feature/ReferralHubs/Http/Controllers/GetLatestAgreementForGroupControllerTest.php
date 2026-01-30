<?php

declare(strict_types=1);

use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\ReferralHubs\Http\Controllers\GetLatestAgreementForGroupController;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

describe(GetLatestAgreementForGroupController::class, function () {
    it('authenticates the endpoint', function () {
        $group = Group::factory()->create();

        getJson(route('api.v2.referral-hubs.agreements-for-group', ['group' => $group->id]))
            ->assertUnauthorized();
    });

    it('throws if the user does not have a default group', function () {
        withoutExceptionHandling();

        $user = User::factory()
            ->active()
            ->referralAgreementExecutor()
            ->create();

        $group = Group::factory()->create();

        getJson(
            uri: route('api.v2.referral-hubs.agreements-for-group', ['group' => $group->id]),
            headers: $this->authenticateAs($user),
        );
    })->throws(UserException::class);

    it('returns not found if the user does not belong to a referral hub', function () {
        withoutExceptionHandling();

        $group = Group::factory()->create();

        getJson(
            uri: route('api.v2.referral-hubs.agreements-for-group', ['group' => $group->id]),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        );
    })->throws(RuntimeException::class);

    it('returns forbidden if the user is not authorised to view agreements', function () {
        $user = User::factory()
            ->active()
            ->create([
                'default_group_id' => Group::factory()->create()->id,
            ]);

        ReferralHub::factory()
            ->for($user->defaultGroup)
            ->create();

        $group = Group::factory()->create();

        getJson(
            uri: route('api.v2.referral-hubs.agreements-for-group', ['group' => $group->id]),
            headers: $this->authenticateAs($user),
        )->assertForbidden();
    });

    it('returns the latest agreement for the given group', function () {
        $groupAppManager = $this->resolveActor('group_app_manager');
        $terms = ReferralHubAgreementTerms::factory()->create();

        $groupAppManager->userSetting()->update([
            'can_execute_referral_hub_agreement' => true,
        ]);

        $hub = ReferralHub::factory()
            ->for($groupAppManager->defaultGroup)
            ->create();

        $otherGroup = Group::factory()->create();
        $otherGroupPrincipal = User::factory()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $otherGroup->id,
            ]);

        ReferralHubAgreement::create([
            'referral_hub_id' => $hub->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'group_id' => $otherGroup->id,
            'created_by_id' => $otherGroupPrincipal->id,
            'created_at' => Date::now()->subDay(),
            'executed_by_id' => $otherGroupPrincipal->id,
            'executed_at' => Date::now()->subDay(),
            'rendered_terms' => 'older terms',
        ]);

        $latestAgreement = ReferralHubAgreement::create([
            'referral_hub_id' => $hub->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'group_id' => $otherGroup->id,
            'created_by_id' => $otherGroupPrincipal->id,
            'created_at' => Date::now(),
            'executed_by_id' => $otherGroupPrincipal->id,
            'executed_at' => Date::now(),
            'rendered_terms' => 'latest terms',
        ]);

        getJson(
            uri: route('api.v2.referral-hubs.agreements-for-group', ['group' => $otherGroup->id]),
            headers: $this->authenticateAs($groupAppManager),
        )->assertOk()
            ->assertJsonPath('agreement.id', $latestAgreement->id);
    });
});
