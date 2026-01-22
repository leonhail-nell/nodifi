<?php

declare(strict_types=1);

use App\Crm\Individuals\Http\Controllers\DetachMarketingTagController;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->actor = User::factory()->newcrm()->create();
    $this->group = $this->actor->defaultGroup;

    Passport::actingAs($this->actor);
});

describe(DetachMarketingTagController::class, function () {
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

        $tag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        $individual->marketingTags()->attach($tag->id);

        deleteJson(route('api.v2.individuals.marketing.tags.destroy', [
            'individual' => $individual,
            'marketingTag' => $tag,
        ]))
            ->assertForbidden();
    });

    it('detaches a tag from an individual', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $tag1 = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Tag 1',
        ]);
        $tag2 = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Tag 2',
        ]);

        $individual->marketingTags()->attach([$tag1->id, $tag2->id]);

        expect($individual->refresh()->marketingTags)->toHaveCount(2);

        deleteJson(route('api.v2.individuals.marketing.tags.destroy', [
            'individual' => $individual,
            'marketingTag' => $tag1,
        ]))
            ->assertNoContent();

        expect($individual->refresh()->marketingTags)
            ->toHaveCount(1)
            ->first()->id->toBe($tag2->id);
    });

    it('deletes tag when no longer attached to any individual', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $tag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Orphan Tag',
        ]);

        $individual->marketingTags()->attach($tag->id);

        deleteJson(route('api.v2.individuals.marketing.tags.destroy', [
            'individual' => $individual,
            'marketingTag' => $tag,
        ]))
            ->assertNoContent();

        expect(MarketingTag::find($tag->id))->toBeNull();
    });

    it('does not delete tag when still attached to other individuals', function () {
        $individual1 = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);
        $individual2 = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $tag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Shared Tag',
        ]);

        $individual1->marketingTags()->attach($tag->id);
        $individual2->marketingTags()->attach($tag->id);

        deleteJson(route('api.v2.individuals.marketing.tags.destroy', [
            'individual' => $individual1,
            'marketingTag' => $tag,
        ]))
            ->assertNoContent();

        // Tag should still exist
        expect(MarketingTag::find($tag->id))->not->toBeNull();
        expect($individual2->refresh()->marketingTags)->toHaveCount(1);
    });

    it('handles detaching a tag that is not attached', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $tag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        // Tag is not attached to individual

        deleteJson(route('api.v2.individuals.marketing.tags.destroy', [
            'individual' => $individual,
            'marketingTag' => $tag,
        ]))
            ->assertNoContent();

        // Tag should be deleted since it has no attachments
        expect(MarketingTag::find($tag->id))->toBeNull();
    });

    it('returns 404 for non-existent tag', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        deleteJson(route('api.v2.individuals.marketing.tags.destroy', [
            'individual' => $individual,
            'marketingTag' => 99999,
        ]))
            ->assertNotFound();
    });
});
