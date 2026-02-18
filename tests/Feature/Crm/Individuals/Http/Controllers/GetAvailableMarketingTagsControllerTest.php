<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->actor = User::factory()->newcrm()->create();
    $this->group = $this->actor->defaultGroup;

    Passport::actingAs($this->actor);
});

describe('for individual', function () {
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

        getJson(route('api.v2.individuals.marketing.tags.index', $individual))
            ->assertForbidden();
    });

    it('returns empty array when no tags exist', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        getJson(route('api.v2.individuals.marketing.tags.index', $individual))
            ->assertOk()
            ->assertJson([]);
    });

    it('returns available tags for the user group ordered alphabetically', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Zulu Tag',
        ]);
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Alpha Tag',
        ]);
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Bravo Tag',
        ]);

        getJson(route('api.v2.individuals.marketing.tags.index', $individual))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveCount(3)
                ->{0}->name->toBe('Alpha Tag')
                ->{1}->name->toBe('Bravo Tag')
                ->{2}->name->toBe('Zulu Tag')
            );
    });

    it('excludes tags already attached to the individual', function () {
        $individual = Individual::factory()
            ->has(MarketingTag::factory()->state([
                'owning_broker_group_id' => $this->group->id,
                'name' => 'Attached Tag',
            ]), 'marketingTags')
            ->create([
                'owning_broker_group_id' => $this->group->id,
            ]);

        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Available Tag',
        ]);

        getJson(route('api.v2.individuals.marketing.tags.index', $individual))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveCount(1)
                ->{0}->name->toBe('Available Tag')
            );
    });

    it('returns empty array when all tags are attached to the individual', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $tags = MarketingTag::factory()->count(3)->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $individual->marketingTags()->attach($tags->pluck('id'));

        getJson(route('api.v2.individuals.marketing.tags.index', $individual))
            ->assertOk()
            ->assertJson([]);
    });

    it('filters tags by search parameter', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'VIP Customer',
        ]);
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Newsletter',
        ]);
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'VIP Partner',
        ]);

        getJson(route('api.v2.individuals.marketing.tags.index', ['individual' => $individual, 'search' => 'VIP']))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveCount(2)
                ->{0}->name->toBe('VIP Customer')
                ->{1}->name->toBe('VIP Partner')
            );
    });

    it('limits results to 15 tags', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        MarketingTag::factory()->count(20)->sequence(
            fn ($sequence) => ['name' => 'Tag '.str_pad((string) ($sequence->index + 1), 2, '0', STR_PAD_LEFT)]
        )->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        getJson(route('api.v2.individuals.marketing.tags.index', $individual))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())->toHaveCount(15));
    });

    it('only returns tags for the user group', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $otherGroup = Group::factory()->create();

        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'My Group Tag',
        ]);
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $otherGroup->id,
            'name' => 'Other Group Tag',
        ]);

        getJson(route('api.v2.individuals.marketing.tags.index', $individual))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveCount(1)
                ->{0}->name->toBe('My Group Tag')
            );
    });

    it('returns correct structure for each tag', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        $tag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Test Tag',
        ]);

        getJson(route('api.v2.individuals.marketing.tags.index', $individual))
            ->assertOk()
            ->assertJson([
                [
                    'id' => $tag->id,
                    'name' => 'Test Tag',
                ],
            ]);
    });

    it('performs case-insensitive search', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'VIP Customer',
        ]);

        getJson(route('api.v2.individuals.marketing.tags.index', ['individual' => $individual, 'search' => 'vip']))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveCount(1)
                ->{0}->name->toBe('VIP Customer')
            );
    });

    it('matches tags with search term in the middle', function () {
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $this->group->id,
        ]);

        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Very Important Person',
        ]);
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'High Priority',
        ]);

        getJson(route('api.v2.individuals.marketing.tags.index', ['individual' => $individual, 'search' => 'important']))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveCount(1)
                ->{0}->name->toBe('Very Important Person')
            );
    });
});

describe('for broker group', function () {
    it('authorises the endpoint', function () {
        $group = Group::factory()->mycrm()->create();

        $userWithoutCrmAccess = tap(User::factory()->create(), function (User $user) use ($group) {
            $user->defaultGroup()->associate($group);
            $user->groups()->attach($group);
            $user->save();
        });

        Passport::actingAs($userWithoutCrmAccess);

        getJson(route('api.v2.individuals.marketing.tags'))
            ->assertForbidden();
    });

    it('returns empty array when no tags exist', function () {
        getJson(route('api.v2.individuals.marketing.tags'))
            ->assertOk()
            ->assertJson([]);
    });

    it('returns all tags for the user group ordered alphabetically', function () {
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Zulu Tag',
        ]);
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Alpha Tag',
        ]);
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Bravo Tag',
        ]);

        getJson(route('api.v2.individuals.marketing.tags'))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveCount(3)
                ->{0}->name->toBe('Alpha Tag')
                ->{1}->name->toBe('Bravo Tag')
                ->{2}->name->toBe('Zulu Tag')
            );
    });

    it('does not exclude tags attached to an individual', function () {
        Individual::factory()
            ->has(MarketingTag::factory()->state([
                'owning_broker_group_id' => $this->group->id,
                'name' => 'Attached Tag',
            ]), 'marketingTags')
            ->create([
                'owning_broker_group_id' => $this->group->id,
            ]);

        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Unattached Tag',
        ]);

        getJson(route('api.v2.individuals.marketing.tags'))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveCount(2)
                ->{0}->name->toBe('Attached Tag')
                ->{1}->name->toBe('Unattached Tag')
            );
    });

    it('only returns tags for the user group', function () {
        $otherGroup = Group::factory()->create();

        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'My Group Tag',
        ]);
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $otherGroup->id,
            'name' => 'Other Group Tag',
        ]);

        getJson(route('api.v2.individuals.marketing.tags'))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveCount(1)
                ->{0}->name->toBe('My Group Tag')
            );
    });

    it('filters tags by search parameter', function () {
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'VIP Customer',
        ]);
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'Newsletter',
        ]);
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $this->group->id,
            'name' => 'VIP Partner',
        ]);

        getJson(route('api.v2.individuals.marketing.tags', ['search' => 'VIP']))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->toHaveCount(2)
                ->{0}->name->toBe('VIP Customer')
                ->{1}->name->toBe('VIP Partner')
            );
    });
});
