<?php

declare(strict_types=1);

use App\Crm\Individuals\Http\Controllers\ToggleMarketingConsentController;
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

describe(ToggleMarketingConsentController::class, function () {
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

        postJson(route('api.v2.individuals.marketing.toggle-consent', $individual))
            ->assertForbidden();
    });

    it('toggles marketing consent from false to true', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'marketing_consent' => false,
        ]);

        postJson(route('api.v2.individuals.marketing.toggle-consent', $individual))
            ->assertNoContent();

        expect($individual->refresh()->marketing_consent)->toBeTrue();
    });

    it('toggles marketing consent from true to false', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'marketing_consent' => true,
        ]);

        postJson(route('api.v2.individuals.marketing.toggle-consent', $individual))
            ->assertNoContent();

        expect($individual->refresh()->marketing_consent)->toBeFalse();
    });
});
