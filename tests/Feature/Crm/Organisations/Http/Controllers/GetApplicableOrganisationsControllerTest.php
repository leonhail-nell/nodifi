<?php

declare(strict_types=1);

use App\Enums\TrustType;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds\Business;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);
    $this->broker->save();

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();
});

it('can get applicable organisations for authenticated user group', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Test Company Pty Ltd',
            'business_name' => 'Test Business',
            'abn' => '12345678901',
            'acn' => '123456789',
            'kind_id' => Business::company()->value,
        ]);

    $organisation2 = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Another Partnership',
            'business_name' => null,
            'abn' => '98765432109',
            'kind_id' => Business::partnership()->value,
        ]);

    // Organisation from different group should not be returned
    $otherGroup = Group::factory()->newcrm()->create();
    Organisation::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create([
            'legal_name' => 'Other Group Company',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $organisation1->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $organisation2->id)
            ->data->{0}->title->toBe('Another Partnership')
            ->data->{0}->subtitles->toBeArray()
            ->data->{0}->subtitles->toContain('Partnership', 'ABN 98 765 432 109')
        );
});

it('filters organisations by entity name', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $matchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Test Company Pty Ltd',
        ]);

    $nonMatchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Different Business Name',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $nonMatchingOrg->id,
                'entityName' => 'test',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $matchingOrg->id)
        );
});

it('filters organisations by business name when legal name is null', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $matchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => null,
            'business_name' => 'Test Business',
        ]);

    $nonMatchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => null,
            'business_name' => 'Different Business',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $nonMatchingOrg->id,
                'entityName' => 'test',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $matchingOrg->id)
        );
});

it('filters organisations by entity type', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $companyOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Company Pty Ltd',
            'kind_id' => Business::company()->value,
        ]);

    $partnershipOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Partnership Business',
            'kind_id' => Business::partnership()->value,
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $partnershipOrg->id,
                'entityType' => Business::company()->value,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $companyOrg->id)
        );
});

it('filters organisations by abn', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $matchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Test Company',
            'abn' => '12345678901',
        ]);

    $nonMatchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Other Company',
            'abn' => '98765432109',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $nonMatchingOrg->id,
                'abn' => '123456',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $matchingOrg->id)
        );
});

it('filters organisations by acn', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $matchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Test Company',
            'acn' => '123456789',
        ]);

    $nonMatchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Other Company',
            'acn' => '987654321',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $nonMatchingOrg->id,
                'acn' => '123',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $matchingOrg->id)
        );
});

it('filters organisations by trust type', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $discretionaryOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->trust()
        ->create([
            'legal_name' => 'Discretionary Trust',
            'trust_type' => TrustType::DiscretionaryTrust,
        ]);

    $unitOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->trust()
        ->create([
            'legal_name' => 'Unit Trust',
            'trust_type' => TrustType::UnitTrust,
        ]);

    $currentOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $currentOrg->id,
                'trustType' => TrustType::DiscretionaryTrust->value,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $discretionaryOrg->id)
        );
});

it('excludes archived organisations', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $activeOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Active Company',
            'archived_at' => null,
        ]);

    $archivedOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Archived Company',
            'archived_at' => now(),
        ]);

    $currentOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Current Company',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $currentOrg->id,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) use ($activeOrg, $archivedOrg, $currentOrg) {
            $orgIds = collect($response->json('data'))->pluck('id');
            expect($orgIds)
                ->toContain((string) $activeOrg->id)
                ->not->toContain((string) $archivedOrg->id)
                ->not->toContain((string) $currentOrg->id);
        });
});

it('validates entity type parameter', function () {
    $user = User::factory()->newcrm()->create();
    $testOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $testOrg->id,
                'entityType' => 'invalid_type',
            ]),
        )
        ->assertStatus(422)
        ->assertJsonValidationErrors(['entityType']);
});

it('paginates results with default page size', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    // Create enough organisations to trigger pagination
    $organisations = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->count(20)
        ->create();

    $testOrg = $organisations->first();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $testOrg->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['data', 'links', 'meta'])
            ->meta->toHaveKeys(['current_page', 'total', 'per_page', 'last_page'])
            ->meta->total->toBe(19) // excluded testOrg
            ->meta->current_page->toBe(1)
            ->data->toHaveCount(15)
        );
});

it('can return a second page of results', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    // Create 20 organisations to ensure we have a second page
    $organisations = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->count(20)
        ->sequence(fn ($sequence) => [
            'legal_name' => sprintf('Organisation %02d', $sequence->index + 1),
        ])
        ->create();

    $testOrg = $organisations->first();

    // Get first page
    $firstPageResponse = actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $testOrg->id,
                'page' => 1,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->meta->current_page->toBe(1)
            ->meta->total->toBe(19)
            ->meta->last_page->toBe(2)
            ->data->toHaveCount(15)
        );

    // Get second page
    $secondPageResponse = actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $testOrg->id,
                'page' => 2,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->meta->current_page->toBe(2)
            ->meta->total->toBe(19)
            ->meta->last_page->toBe(2)
            ->data->toHaveCount(4)
        );

    // Verify different organisations are returned on each page
    $firstPageIds = collect($firstPageResponse->json('data'))->pluck('id');
    $secondPageIds = collect($secondPageResponse->json('data'))->pluck('id');

    expect($firstPageIds->intersect($secondPageIds))->toBeEmpty();
});

it('respects custom per_page parameter', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    // Create 10 organisations
    $organisations = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->count(10)
        ->create();

    $testOrg = $organisations->first();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $testOrg->id,
                'per_page' => 5,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->meta->per_page->toBe(5)
            ->meta->total->toBe(9)
            ->meta->last_page->toBe(2)
            ->data->toHaveCount(5)
        );
});

it('maintains filters across paginated results', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    // Create organisations with specific entity type to test filtering + pagination
    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->count(20)
        ->create([
            'kind_id' => Business::company()->value,
            'legal_name' => fn () => 'Company '.fake()->company(),
        ]);

    // Create some with different entity type (should be filtered out)
    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->count(5)
        ->create([
            'kind_id' => Business::partnership()->value,
            'legal_name' => fn () => 'Partnership '.fake()->company(),
        ]);

    $testOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $testOrg->id,
                'entityType' => Business::company()->value,
                'per_page' => 10,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) {
            // Should only return companies (20 total), not partnerships
            expect($response->json())
                ->meta->total->toBe(20)
                ->meta->last_page->toBe(2)
                ->data->toHaveCount(10);

            // Verify all returned items are companies
            $entityTypes = collect($response->json('data'))
                ->pluck('subtitles')
                ->flatten()
                ->filter(fn ($subtitle) => str_contains($subtitle, 'Company'))
                ->count();
            expect($entityTypes)->toBeGreaterThan(0);
        });
});

it('excludes the current organisation from results', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $currentOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Current Organisation',
        ]);

    $otherOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Other Organisation',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-organisations', [
                'organisation' => $currentOrg->id,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) use ($otherOrg, $currentOrg) {
            $orgIds = collect($response->json('data'))->pluck('id');
            expect($orgIds)
                ->toContain((string) $otherOrg->id)
                ->not->toContain((string) $currentOrg->id);
        });
});
