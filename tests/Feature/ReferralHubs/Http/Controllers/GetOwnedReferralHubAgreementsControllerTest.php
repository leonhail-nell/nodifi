<?php

declare(strict_types=1);

use App\Exceptions\UserException;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\ReferralHubs\Http\Controllers\GetOwnedReferralHubAgreementsController;
use App\User;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

describe(GetOwnedReferralHubAgreementsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.referral-hubs.owned.agreements'))->assertUnauthorized();
    });

    it('throws if the user does not have a default group', function () {
        withoutExceptionHandling();

        $user = User::factory()
            ->active()
            ->referralAgreementExecutor()
            ->create();

        getJson(
            uri: route('api.v2.referral-hubs.owned.agreements'),
            headers: $this->authenticateAs($user)
        );
    })->throws(UserException::class);

    it('returns a forbidden if the user does not belong to a referral hub', function () {
        getJson(
            uri: route('api.v2.referral-hubs.owned.agreements'),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager'))
        )->assertNotFound();
    });

    it('returns a list of agreements for the owned hub', function () {
        $groupAppManager = $this->resolveActor('group_app_manager');
        $terms = ReferralHubAgreementTerms::factory()->create();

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
            'created_at' => Date::now(),
            'executed_by_id' => $otherGroupPrincipal->id,
            'executed_at' => Date::now(),
        ]);

        getJson(
            uri: route('api.v2.referral-hubs.owned.agreements'),
            headers: $this->authenticateAs($groupAppManager),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))->toHaveCount(1));
    });

    it('returns a list of agreements for the owned hub filtered by name', function () {
        $groupAppManager = $this->resolveActor('group_app_manager');
        $terms = ReferralHubAgreementTerms::factory()->create();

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
            'created_at' => Date::now(),
            'executed_by_id' => $otherGroupPrincipal->id,
            'executed_at' => Date::now(),
        ]);

        $missingGroup = Group::factory()->create();
        $missingGroupPrincipal = User::factory()->create([
            'default_group_id' => $otherGroup->id,
        ]);

        ReferralHubAgreement::create([
            'referral_hub_id' => $hub->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'group_id' => $missingGroup->id,
            'created_by_id' => $missingGroupPrincipal->id,
            'created_at' => Date::now(),
            'executed_by_id' => $missingGroupPrincipal->id,
            'executed_at' => Date::now(),
        ]);

        getJson(
            uri: route('api.v2.referral-hubs.owned.agreements', [
                'filter' => $otherGroup->name,
            ]),
            headers: $this->authenticateAs($groupAppManager),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data'))
                ->toHaveCount(1)
                ->and($response->json('data.0'))
                ->group->id->toBe($otherGroup->id)
            );
    });
});
