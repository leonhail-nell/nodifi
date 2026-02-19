<?php

declare(strict_types=1);

use App\Crm\Individuals\Actions\AttachMarketingTags;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use App\MyCRM\MyCrm;
use App\MyCRM\Requests\Contacts\UpdatePersonSegmentationRequest;
use App\User;
use Illuminate\Support\Collection;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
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

    it('syncs segmentation to MyCRM when individual has mycrm_id and owner has mycrm_id', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => '12345']);
        $group = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedByBrokerGroup($group)
            ->ownedBy($owner)
            ->create([
                'mycrm_id' => 999,
            ]);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            UpdatePersonSegmentationRequest::class => MockResponse::make([
                'success' => true,
            ], status: 200),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['VIP Customer', 'Newsletter Subscriber'],
            replace: false
        );

        // Assert the segmentation sync was sent
        $mockedClient->getMockClient()->assertSent(GetClientCredentialsTokenRequest::class);
        $mockedClient->getMockClient()->assertSent(UpdatePersonSegmentationRequest::class);

        expect($individual->refresh()->marketingTags)
            ->toHaveCount(2);
    });

    it('does not sync segmentation to MyCRM when individual lacks mycrm_id', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => '12345']);
        $group = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedByBrokerGroup($group)
            ->ownedBy($owner)
            ->create([
                'mycrm_id' => null,
            ]);

        // Mock MyCRM client to ensure no requests are sent
        app()->instance(MyCrm::class, $mockedClient = test()->mycrmClient([]));

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['VIP Customer'],
            replace: false
        );

        // Assert no MyCRM requests were sent
        $mockedClient->getMockClient()->assertNothingSent();

        expect($individual->refresh()->marketingTags)->toHaveCount(1);
    });

    it('does not sync segmentation to MyCRM when owner lacks mycrm_id', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => null]);
        $group = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedByBrokerGroup($group)
            ->ownedBy($owner)
            ->create([
                'mycrm_id' => 999,
            ]);

        // Action should complete without making MyCRM requests
        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['VIP Customer'],
            replace: false
        );

        // Marketing tag should be attached despite not syncing to MyCRM
        expect($individual->refresh()->marketingTags)->toHaveCount(1);
    });

    it('does not sync segmentation to MyCRM when individual has no owner', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $group = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedByBrokerGroup($group)
            ->create([
                'mycrm_id' => 999,
                'owning_user_id' => null,
            ]);

        // Mock MyCRM client to ensure no requests are sent
        app()->instance(MyCrm::class, $mockedClient = test()->mycrmClient([]));

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['VIP Customer'],
            replace: false
        );

        // Assert no MyCRM requests were sent
        $mockedClient->getMockClient()->assertNothingSent();

        expect($individual->refresh()->marketingTags)->toHaveCount(1);
    });

    it('does syncs segmentation to MyCRM when no tags are attached', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => '12345']);
        $group = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedByBrokerGroup($group)
            ->ownedBy($owner)
            ->create([
                'mycrm_id' => 999,
            ]);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            UpdatePersonSegmentationRequest::class => MockResponse::make([
                'success' => true,
            ], status: 200),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: [],
            replace: false
        );

        // Assert no MyCRM requests were sent
        $mockedClient->getMockClient()->assertSent(UpdatePersonSegmentationRequest::class);

        expect($individual->refresh()->marketingTags)->toHaveCount(0);
    });

    it('syncs all current tags to MyCRM including previously attached tags when replace is false', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => '12345']);
        $group = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedByBrokerGroup($group)
            ->ownedBy($owner)
            ->create([
                'mycrm_id' => 999,
            ]);

        // Attach an existing tag first
        $existingTag = MarketingTag::factory()->create([
            'owning_broker_group_id' => $group->id,
            'name' => 'Existing Tag',
        ]);
        $individual->marketingTags()->attach($existingTag->id);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            UpdatePersonSegmentationRequest::class => MockResponse::make([
                'success' => true,
            ], status: 200),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        app(AttachMarketingTags::class)(
            individual: $individual,
            group: $group,
            tagNames: ['New Tag'],
            replace: false
        );

        // Assert the segmentation sync was sent with ALL tags (existing + new)
        $mockedClient->getMockClient()->assertSent(UpdatePersonSegmentationRequest::class);

        expect($individual->refresh()->marketingTags)
            ->toHaveCount(2)
            ->pluck('name')->toArray()
            ->toContain('Existing Tag')
            ->toContain('New Tag');
    });
});
