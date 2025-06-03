<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Http\Controllers\GetOwnedGroupReferrersController;
use App\User;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetOwnedGroupReferrersController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(
            route('api.v2.referral-hubs.owned.available-referrers', [
                'group' => '1',
            ])
        )->assertUnauthorized();
    });

    it('rejects the group provided if not in apart of the users agreements', function () {
        $actor = $this->resolveActor('user');
        $defaultGroup = $actor->defaultGroup;

        ReferralHub::factory()
            ->for($defaultGroup)
            ->open()
            ->create();

        $group = Group::factory()->create();

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.available-referrers',
                parameters: ['group' => $group->id],
            ),
            headers: $this->authenticateAs($actor),
        )->assertForbidden();
    });

    it('returns a referral hubs referring partner groups', function () {
        $actor = User::factory()
            ->active()
            ->withDefaultGroup()
            ->create();

        $defaultGroup = $actor->defaultGroup;

        $referralHub = ReferralHub::factory()
            ->for($defaultGroup)
            ->open()
            ->create();

        ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $defaultGroup->id,
        ])->create();

        ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
            'group_id' => Group::factory()->create()->id,
        ])->create();

        $userGroup = Group::factory()
            ->hasAttached(User::factory()->createMany(2))
            ->create();

        ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $userGroup->id,
        ])->create();

        ReferralHubAgreement::factory([
            'referral_hub_id' => ReferralHub::factory()
                ->for($otherGroup = Group::factory()->create())
                ->create(),
            'group_id' => $otherGroup->id,
        ])->create();

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.available-referrers',
                parameters: ['group' => $userGroup],
            ),
            headers: $this->authenticateAs($actor),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->toHaveCount(2)
            );
    });
});
