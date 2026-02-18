<?php

declare(strict_types=1);

use App\Crm\Individuals\Actions\DetachMarketingTags;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('detaches a single tag from an individual', function () {
    $group = Group::factory()
        ->newcrm()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $tag = MarketingTag::factory()
        ->ownedByBrokerGroup($group)
        ->create(['name' => 'VIP Customer']);

    $individual->marketingTags()->attach($tag->id);

    expect($individual->refresh()->marketingTags)->toHaveCount(1);

    app(DetachMarketingTags::class)(
        individual: $individual,
        tags: collect([$tag]),
    );

    expect($individual->refresh()->marketingTags)->toHaveCount(0);
});

it('detaches multiple tags from an individual', function () {
    $group = Group::factory()
        ->newcrm()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $tags = MarketingTag::factory()
        ->ownedByBrokerGroup($group)
        ->count(3)
        ->create();

    $individual->marketingTags()->attach($tags->pluck('id'));

    expect($individual->refresh()->marketingTags)->toHaveCount(3);

    app(DetachMarketingTags::class)(
        individual: $individual,
        tags: $tags,
    );

    expect($individual->refresh()->marketingTags)->toHaveCount(0);
});

it('only detaches specified tags and keeps the rest', function () {
    $group = Group::factory()
        ->newcrm()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $keepTag = MarketingTag::factory()
        ->ownedByBrokerGroup($group)
        ->create(['name' => 'Keep This']);

    $removeTag = MarketingTag::factory()
        ->ownedByBrokerGroup($group)
        ->create(['name' => 'Remove This']);

    $individual->marketingTags()->attach([$keepTag->id, $removeTag->id]);

    expect($individual->refresh()->marketingTags)->toHaveCount(2);

    app(DetachMarketingTags::class)(
        individual: $individual,
        tags: collect([$removeTag]),
    );

    expect($individual->refresh()->marketingTags)
        ->toHaveCount(1)
        ->first()->name->toBe('Keep This');
});

it('deletes orphaned tags that have no remaining individuals', function () {
    $group = Group::factory()
        ->newcrm()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $tag = MarketingTag::factory()
        ->ownedByBrokerGroup($group)
        ->create(['name' => 'Orphan Tag']);

    $individual->marketingTags()->attach($tag->id);

    app(DetachMarketingTags::class)(
        individual: $individual,
        tags: collect([$tag]),
    );

    expect(MarketingTag::where('name', 'Orphan Tag')->exists())->toBeFalse();
});

it('keeps tags that are still attached to other individuals', function () {
    $group = Group::factory()
        ->newcrm()
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $tag = MarketingTag::factory()
        ->ownedByBrokerGroup($group)
        ->create(['name' => 'Shared Tag']);

    $individual1->marketingTags()->attach($tag->id);
    $individual2->marketingTags()->attach($tag->id);

    app(DetachMarketingTags::class)(
        individual: $individual1,
        tags: collect([$tag]),
    );

    expect($individual1->refresh()->marketingTags)->toHaveCount(0)
        ->and(MarketingTag::where('name', 'Shared Tag')->exists())->toBeTrue()
        ->and($individual2->refresh()->marketingTags)->toHaveCount(1);
});

it('handles a mix of orphaned and shared tags', function () {
    $group = Group::factory()
        ->newcrm()
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $orphanTag = MarketingTag::factory()
        ->ownedByBrokerGroup($group)
        ->create(['name' => 'Orphan Tag']);

    $sharedTag = MarketingTag::factory()
        ->ownedByBrokerGroup($group)
        ->create(['name' => 'Shared Tag']);

    $individual1->marketingTags()->attach([$orphanTag->id, $sharedTag->id]);
    $individual2->marketingTags()->attach($sharedTag->id);

    app(DetachMarketingTags::class)(
        individual: $individual1,
        tags: collect([$orphanTag, $sharedTag]),
    );

    expect($individual1->refresh()->marketingTags)->toHaveCount(0)
        ->and(MarketingTag::where('name', 'Orphan Tag')->exists())->toBeFalse()
        ->and(MarketingTag::where('name', 'Shared Tag')->exists())->toBeTrue();
});

it('handles an empty collection gracefully', function () {
    $group = Group::factory()
        ->newcrm()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $tag = MarketingTag::factory()
        ->ownedByBrokerGroup($group)
        ->create(['name' => 'Untouched Tag']);

    $individual->marketingTags()->attach($tag->id);

    app(DetachMarketingTags::class)(
        individual: $individual,
        tags: collect(),
    );

    expect($individual->refresh()->marketingTags)
        ->toHaveCount(1)
        ->first()->name->toBe('Untouched Tag');
});

it('returns void', function () {
    $group = Group::factory()
        ->newcrm()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $tag = MarketingTag::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $individual->marketingTags()->attach($tag->id);

    $result = app(DetachMarketingTags::class)(
        individual: $individual,
        tags: collect([$tag]),
    );

    expect($result)->toBeNull();
});
