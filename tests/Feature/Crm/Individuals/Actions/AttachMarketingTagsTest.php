<?php

declare(strict_types=1);

use App\Crm\Individuals\Actions\AttachMarketingTags;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use Illuminate\Support\Collection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(AttachMarketingTags::class, function () {
    it('attaches a single tag to an individual', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        $tags = app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['VIP Customer'],
            replace: false
        );

        expect($tags)->toHaveCount(1);
        expect($tags->first())
            ->name->toBe('VIP Customer')
            ->owning_broker_group_id->toBe($group->id);

        expect($individual->refresh()->marketingTags)->toHaveCount(1);
        expect($individual->marketingTags->first()->name)->toBe('VIP Customer');
    });

    it('attaches multiple tags to an individual', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        $tags = app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['VIP Customer', 'Newsletter Subscriber', 'Event Attendee'],
            replace: false
        );

        expect($tags)->toHaveCount(3);
        expect($individual->refresh()->marketingTags)->toHaveCount(3);
        expect($individual->marketingTags->pluck('name')->toArray())
            ->toContain('VIP Customer')
            ->toContain('Newsletter Subscriber')
            ->toContain('Event Attendee');
    });

    it('creates new tags when they do not exist', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        expect(MarketingTag::where('name', 'New Tag')->count())->toBe(0);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['New Tag'],
            replace: false
        );

        expect(MarketingTag::where('name', 'New Tag')->count())->toBe(1);
        expect($individual->refresh()->marketingTags->first()->name)->toBe('New Tag');
    });

    it('reuses existing tags when they already exist in group', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        $existingTag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $group->id,
            'name' => 'Existing Tag',
        ]);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['Existing Tag'],
            replace: false
        );

        // Should not create duplicate tag
        expect(MarketingTag::where('name', 'Existing Tag')->count())->toBe(1);
        expect($individual->refresh()->marketingTags->first()->id)->toBe($existingTag->id);
    });

    it('scopes tags to correct broker group', function () {
        $group1 = Group::factory()->newcrm()->create();
        $group2 = Group::factory()->newcrm()->create();

        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group1->id,
        ]);

        // Create tag with same name in group2
        MarketingTag::factory()->create([
            'owning_broker_group_id' => $group2->id,
            'name' => 'VIP Customer',
        ]);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group1,
            tagNames: ['VIP Customer'],
            replace: false
        );

        // Should create a new tag for group1
        expect(MarketingTag::where('name', 'VIP Customer')->count())->toBe(2);
        expect($individual->refresh()->marketingTags->first())
            ->owning_broker_group_id->toBe($group1->id);
    });

    it('keeps existing tags when replace is false (additive behavior)', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        $existingTag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $group->id,
            'name' => 'Existing Tag',
        ]);

        $individual->marketingTags()->attach($existingTag->id);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['New Tag'],
            replace: false
        );

        expect($individual->refresh()->marketingTags)->toHaveCount(2);
        expect($individual->marketingTags->pluck('name')->toArray())
            ->toContain('Existing Tag')
            ->toContain('New Tag');
    });

    it('removes existing tags when replace is true (replacement behavior)', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        $existingTag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $group->id,
            'name' => 'Old Tag',
        ]);

        $individual->marketingTags()->attach($existingTag->id);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['New Tag'],
            replace: true
        );

        expect($individual->refresh()->marketingTags)->toHaveCount(1);
        expect($individual->marketingTags->first()->name)->toBe('New Tag');
    });

    it('removes all tags when empty array is passed with replace true', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        $existingTag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $group->id,
            'name' => 'Existing Tag',
        ]);

        $individual->marketingTags()->attach($existingTag->id);
        expect($individual->refresh()->marketingTags)->toHaveCount(1);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: [],
            replace: true
        );

        expect($individual->refresh()->marketingTags)->toHaveCount(0);
    });

    it('keeps existing tags when empty array is passed with replace false', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        $existingTag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $group->id,
            'name' => 'Existing Tag',
        ]);

        $individual->marketingTags()->attach($existingTag->id);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: [],
            replace: false
        );

        expect($individual->refresh()->marketingTags)->toHaveCount(1);
        expect($individual->marketingTags->first()->name)->toBe('Existing Tag');
    });

    it('deduplicates tag names in input array', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['VIP Customer', 'VIP Customer', 'Newsletter'],
            replace: false
        );

        expect($individual->refresh()->marketingTags)->toHaveCount(2);
        expect($individual->marketingTags->pluck('name')->toArray())
            ->toContain('VIP Customer')
            ->toContain('Newsletter');

        // Only one 'VIP Customer' tag should be created
        expect(MarketingTag::where('name', 'VIP Customer')->count())->toBe(1);
    });

    it('does not create duplicate attachments when same tag is attached twice with replace false', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['VIP Customer'],
            replace: false
        );

        expect($individual->refresh()->marketingTags)->toHaveCount(1);

        // Attach same tag again
        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['VIP Customer'],
            replace: false
        );

        // Should still only have one attachment
        expect($individual->refresh()->marketingTags)->toHaveCount(1);
    });

    it('handles multiple tags with some existing and some new', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        $existingTag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $group->id,
            'name' => 'Existing Tag',
        ]);

        $tags = app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['Existing Tag', 'New Tag 1', 'New Tag 2'],
            replace: false
        );

        expect($tags)->toHaveCount(3);
        expect($individual->refresh()->marketingTags)->toHaveCount(3);

        // Verify the existing tag was reused
        expect($individual->marketingTags->contains('id', $existingTag->id))->toBeTrue();

        // Verify new tags were created
        expect(MarketingTag::where('name', 'New Tag 1')->exists())->toBeTrue();
        expect(MarketingTag::where('name', 'New Tag 2')->exists())->toBeTrue();
    });

    it('returns collection of marketing tags', function () {
        $group = Group::factory()->newcrm()->create();
        $individual = Individual::factory()->create([
            'owning_broker_group_id' => $group->id,
        ]);

        $tags = app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['Tag 1', 'Tag 2'],
            replace: false
        );

        expect($tags)
            ->toBeInstanceOf(Collection::class)
            ->toHaveCount(2)
            ->toContainOnlyInstancesOf(MarketingTag::class);
    });
});
