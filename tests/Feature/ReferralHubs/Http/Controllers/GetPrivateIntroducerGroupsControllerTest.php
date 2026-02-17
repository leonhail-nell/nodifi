<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\ReferralHubs\Http\Controllers\GetPrivateIntroducerGroupsController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetPrivateIntroducerGroupsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.referral-hubs.owned.private-introducer-groups'))->assertUnauthorized();
    });

    it('returns private introducer groups for authenticated user', function () {
        $actor = $this->resolveActor('user');
        $defaultGroup = $actor->defaultGroup;

        $introducerGroup1 = Group::factory()->introducer()->create(['destination_group_id' => $defaultGroup->id]);
        $introducerGroup2 = Group::factory()->introducer()->create(['destination_group_id' => $defaultGroup->id]);

        // Introducer group for a different broker — should not appear
        Group::factory()->introducer()->create();

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.private-introducer-groups',
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->toHaveCount(2)
                ->sequence(
                    fn ($item) => $item->id->toBeIn([(string) $introducerGroup1->id, (string) $introducerGroup2->id]),
                    fn ($item) => $item->id->toBeIn([(string) $introducerGroup1->id, (string) $introducerGroup2->id]),
                )
            );
    });
});
