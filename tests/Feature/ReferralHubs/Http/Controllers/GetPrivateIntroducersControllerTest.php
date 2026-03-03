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

    it('returns users from the introducer group that is a partner of the broker group', function () {
        $actor = $this->resolveActor('user');
        $brokerGroup = $actor->defaultGroup;

        $introducerGroup = Group::factory()->introducer()->create(['destination_group_id' => $brokerGroup->id]);

        $user1 = User::factory()->active()->withIntroducerSupportRole()->create([
            'default_group_id' => $introducerGroup->id,
            'first_name' => 'ZZZ',
            'last_name' => '',
        ]);
        $user2 = User::factory()->active()->withIntroducerRole()->create([
            'default_group_id' => $introducerGroup->id,
            'first_name' => 'AAA',
            'last_name' => '',
        ]);
        // Excluded as this user has no introducer role.
        $user3 = User::factory()->active()->create([
            'default_group_id' => $introducerGroup->id,
            'first_name' => 'MMM',
            'last_name' => '',
        ]);
        $introducerGroup->users()->attach([$user1->id, $user2->id, $user3->id]);

        // User in another partner group — should not appear
        $otherIntroducerGroup = Group::factory()->introducer()->create(['destination_group_id' => $brokerGroup->id]);
        $otherUser = User::factory()->active()->create();
        $otherIntroducerGroup->users()->attach($otherUser->id);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.available-introducers',
                parameters: ['group' => $introducerGroup],
            ),
            headers: $this->authenticateAs($actor),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->toHaveCount(2)
                ->{0}->name->toBe('AAA')
                ->{1}->name->toBe('ZZZ')
            );
    });

    it('returns an empty collection when the introducer group is not a partner of the broker group', function () {
        $actor = $this->resolveActor('user');

        // Introducer group pointing to a different broker — not a partner of the actor's group
        $unrelatedGroup = Group::factory()->introducer()->create();
        $user = User::factory()->active()->create();
        $unrelatedGroup->users()->attach($user->id);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.available-introducers',
                parameters: ['group' => $unrelatedGroup],
            ),
            headers: $this->authenticateAs($actor),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->toHaveCount(0)
            );
    });
});
