<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\ReferralHubs\Http\Controllers\GetPrivateIntroducersController;
use App\User;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetPrivateIntroducersController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(
            route('api.v2.referral-hubs.owned.available-introducers', [
                'group' => '1',
            ])
        )->assertUnauthorized();
    });

    it('returns users whose default group has destination_group_id matching the given group', function () {
        $actor = $this->resolveActor('user');
        $brokerGroup = $actor->defaultGroup;

        $introducerGroup1 = Group::factory()->introducer()->create(['destination_group_id' => $brokerGroup->id]);
        $introducerGroup2 = Group::factory()->introducer()->create(['destination_group_id' => $brokerGroup->id]);

        $user1 = User::factory()->active()->create(['default_group_id' => $introducerGroup1->id]);
        $user2 = User::factory()->active()->create(['default_group_id' => $introducerGroup2->id]);

        // User in an unrelated introducer group — should not appear
        $otherIntroducerGroup = Group::factory()->introducer()->create();
        User::factory()->active()->create(['default_group_id' => $otherIntroducerGroup->id]);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.available-introducers',
                parameters: ['group' => $brokerGroup],
            ),
            headers: $this->authenticateAs($actor),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->toHaveCount(2)
                ->sequence(
                    fn ($item) => $item->id->toBeIn([(string) $user1->id, (string) $user2->id]),
                    fn ($item) => $item->id->toBeIn([(string) $user1->id, (string) $user2->id]),
                )
            );
    });

    it('returns an empty collection when no users have a matching destination group', function () {
        $actor = $this->resolveActor('user');
        $brokerGroup = $actor->defaultGroup;

        // Introducer group pointing to a different broker
        $otherIntroducerGroup = Group::factory()->introducer()->create();
        User::factory()->active()->create(['default_group_id' => $otherIntroducerGroup->id]);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.available-introducers',
                parameters: ['group' => $brokerGroup],
            ),
            headers: $this->authenticateAs($actor),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->toHaveCount(0)
            );
    });
});
