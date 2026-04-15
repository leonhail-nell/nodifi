<?php

declare(strict_types=1);

use App\Crm\Individuals\Http\Controllers\ToggleStayingInTouchController;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->actor = User::factory()->newcrm()->create();
    $this->group = $this->actor->defaultGroup;

    Passport::actingAs($this->actor);
});

describe(ToggleStayingInTouchController::class, function () {
    it('authorises the endpoint', function () {
        $group = Group::factory()->mycrm()->create();

        $userWithoutCrmAccess = tap(User::factory()->create(), function (User $user) use ($group) {
            $user->defaultGroup()->associate($group);
            $user->groups()->attach($group);
            $user->save();
        });

        Passport::actingAs($userWithoutCrmAccess);

        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        postJson(route('api.v2.individuals.marketing.toggle-staying-in-touch', $individual))
            ->assertForbidden();
    });

    it('toggles staying in touch from false to true', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'staying_in_touch' => false,
        ]);

        postJson(route('api.v2.individuals.marketing.toggle-staying-in-touch', $individual))
            ->assertNoContent();

        expect($individual->refresh()->staying_in_touch)->toBeTrue();
    });

    it('toggles staying in touch from true to false', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'staying_in_touch' => true,
        ]);

        postJson(route('api.v2.individuals.marketing.toggle-staying-in-touch', $individual))
            ->assertNoContent();

        expect($individual->refresh()->staying_in_touch)->toBeFalse();
    });
});
