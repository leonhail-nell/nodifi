<?php

declare(strict_types=1);

use App\Crm\Individuals\Http\Controllers\AttachMarketingTagController;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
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

describe(AttachMarketingTagController::class, function () {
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

        postJson(route('api.v2.individuals.marketing.tags.store', $individual), [
            'name' => 'Test Tag',
        ])
            ->assertForbidden();
    });

    it('requires either id or name', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        postJson(route('api.v2.individuals.marketing.tags.store', $individual), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['id', 'name']);
    });

    it('attaches an existing tag by id', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $tag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Existing Tag',
        ]);

        postJson(route('api.v2.individuals.marketing.tags.store', $individual), [
            'id' => $tag->id,
        ])
            ->assertOk()
            ->assertJson([
                'id' => $tag->id,
                'name' => 'Existing Tag',
            ]);

        expect($individual->refresh()->marketingTags)
            ->toHaveCount(1)
            ->first()->id->toBe($tag->id);
    });

    it('creates and attaches a new tag by name', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        postJson(route('api.v2.individuals.marketing.tags.store', $individual), [
            'name' => 'Brand New Tag',
        ])
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'Brand New Tag',
            ]);

        expect($individual->refresh()->marketingTags)
            ->toHaveCount(1)
            ->first()->name->toBe('Brand New Tag');

        expect(MarketingTag::where('name', 'Brand New Tag')->exists())->toBeTrue();
    });

    it('attaches existing tag when name matches within group', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $existingTag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Existing Tag',
        ]);

        postJson(route('api.v2.individuals.marketing.tags.store', $individual), [
            'name' => 'Existing Tag',
        ])
            ->assertOk()
            ->assertJson([
                'id' => $existingTag->id,
                'name' => 'Existing Tag',
            ]);

        expect($individual->refresh()->marketingTags)
            ->toHaveCount(1)
            ->first()->id->toBe($existingTag->id);

        // Ensure no duplicate tag was created
        expect(MarketingTag::where('name', 'Existing Tag')->count())->toBe(1);
    });

    it('validates that id belongs to user group', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $otherGroup = Group::factory()->create();
        $otherTag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $otherGroup->id,
            'name' => 'Other Group Tag',
        ]);

        postJson(route('api.v2.individuals.marketing.tags.store', $individual), [
            'id' => $otherTag->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['id']);
    });

    it('does not create duplicate attachment', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $tag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Existing Tag',
        ]);

        $individual->marketingTags()->attach($tag->id);

        postJson(route('api.v2.individuals.marketing.tags.store', $individual), [
            'id' => $tag->id,
        ])
            ->assertOk();

        expect($individual->refresh()->marketingTags)->toHaveCount(1);
    });

    it('creates new tag in correct group', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        postJson(route('api.v2.individuals.marketing.tags.store', $individual), [
            'name' => 'New Tag',
        ])
            ->assertOk();

        $tag = MarketingTag::where('name', 'New Tag')->first();

        expect($tag->owning_broker_group_id)->toBe($this->group->id);
    });

    it('prefers id over name when both provided', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $existingTag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Existing Tag',
        ]);

        postJson(route('api.v2.individuals.marketing.tags.store', $individual), [
            'id' => $existingTag->id,
            'name' => 'Different Name',
        ])
            ->assertOk()
            ->assertJson([
                'id' => $existingTag->id,
                'name' => 'Existing Tag',
            ]);

        // Ensure no new tag was created
        expect(MarketingTag::where('name', 'Different Name')->exists())->toBeFalse();
    });

    it('creates new tag when same name exists in different group', function () {
        $otherGroup = Group::factory()->newcrm()->create();

        MarketingTag::factory()->create([
            'owning_broker_group_id' => $otherGroup->id,
            'name' => 'VIP Customer',
        ]);

        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        postJson(route('api.v2.individuals.marketing.tags.store', $individual), [
            'name' => 'VIP Customer',
        ])
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'VIP Customer',
            ]);

        // A new tag should be created for this group
        expect(MarketingTag::where('name', 'VIP Customer')->count())->toBe(2);
        expect($individual->refresh()->marketingTags)
            ->toHaveCount(1)
            ->first()->owning_broker_group_id->toBe($this->group->id);
    });

    it('returns the newly attached tag when individual already has multiple tags', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        // Attach existing tags to the individual
        $existingTag1 = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Existing Tag 1',
        ]);

        $existingTag2 = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Existing Tag 2',
        ]);

        $individual->marketingTags()->attach([$existingTag1->id, $existingTag2->id]);

        // Attach a new tag
        $newTag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'New Tag',
        ]);

        $response = postJson(route('api.v2.individuals.marketing.tags.store', $individual), [
            'id' => $newTag->id,
        ])
            ->assertOk()
            ->assertJson([
                'id' => $newTag->id,
                'name' => 'New Tag',
            ]);

        // Verify the individual now has all three tags
        expect($individual->refresh()->marketingTags)->toHaveCount(3);

        // Verify the response returns the newly attached tag, not one of the existing tags
        expect($response->json('id'))->toBe($newTag->id);
        expect($response->json('name'))->toBe('New Tag');
    });

    it('returns the newly created tag when individual already has multiple tags', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        // Attach existing tags to the individual
        $existingTag1 = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Existing Tag 1',
        ]);

        $existingTag2 = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Existing Tag 2',
        ]);

        $individual->marketingTags()->attach([$existingTag1->id, $existingTag2->id]);

        // Create and attach a new tag by name
        $response = postJson(route('api.v2.individuals.marketing.tags.store', $individual), [
            'name' => 'Brand New Tag',
        ])
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'Brand New Tag',
            ]);

        // Verify the individual now has all three tags
        expect($individual->refresh()->marketingTags)->toHaveCount(3);

        // Verify the response returns the newly created tag, not one of the existing tags
        expect($response->json('name'))->toBe('Brand New Tag');
        expect($response->json('id'))->not->toBeIn([$existingTag1->id, $existingTag2->id]);
    });
});
