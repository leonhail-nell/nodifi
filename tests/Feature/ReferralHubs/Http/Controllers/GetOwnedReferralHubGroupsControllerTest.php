<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;

use App\ReferralHubs\Http\Controllers\GetOwnedReferralHubGroupsController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetOwnedReferralHubGroupsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.referral-hubs.owned.available-groups'))->assertUnauthorized();
    });

    it('returns a referral hubs referring partner groups', function () {
        $actor = $this->resolveActor('user');
        $defaultGroup = $actor->defaultGroup;

        $referralHub = ReferralHub::factory()
            ->for($defaultGroup)
            ->open()
            ->create();

        $agreement1 = ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
            'group_id' => $defaultGroup->id,
        ])->create();

        $agreement2 = ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
            'group_id' => Group::factory()->create()->id,
        ])->create();

        $agreement3 = ReferralHubAgreement::factory([
            'referral_hub_id' => $referralHub->id,
            'group_id' => Group::factory()->create()->id,
        ])->create();

        ReferralHubAgreement::factory([
            'referral_hub_id' => ReferralHub::factory()
                ->for($otherGroup = Group::factory()->create())
                ->create(),
            'group_id' => $otherGroup->id,
        ])->create();

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.available-groups',
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->toHaveCount(3)
                ->{0}->id->toBe($agreement1->group->id)
                ->{1}->id->toBe($agreement2->group->id)
                ->{2}->id->toBe($agreement3->group->id)
            );
    });
});
