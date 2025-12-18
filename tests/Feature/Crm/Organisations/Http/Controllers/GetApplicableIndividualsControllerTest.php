<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use App\Values\AustralianPhoneNumber;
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
});

it('can get applicable individuals for authenticated user group', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $testOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'middle_name' => null,
            'last_name' => 'Smith',
            'email' => 'jane.smith@email.test',
            'phone' => AustralianPhoneNumber::make('0400000000'),
        ]);

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'last_name' => 'Doe',
            'email' => 'john.doe@email.test',
            'phone' => AustralianPhoneNumber::make('0411111111'),
        ]);

    // Individual from different group should not be returned
    $otherGroup = Group::factory()->newcrm()->create();
    Individual::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create([
            'first_name' => 'Other',
            'last_name' => 'Person',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(2)
            ->data->{0}->id->toBe((string) $individual1->id)
            ->data->{0}->title->toBe('Jane Smith')
            ->data->{0}->subtitles->toBeArray()
            ->data->{0}->subtitles->toContain('0400 000 000', 'jane.smith@email.test')
        );
});

it('filters individuals by first name', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $testOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

    $nonMatchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
                'firstName' => 'jane',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $matchingIndividual->id)
        );
});

it('filters individuals by last name', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $testOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

    $nonMatchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
                'lastName' => 'smith',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $matchingIndividual->id)
        );
});

it('filters individuals by phone', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $testOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'phone' => AustralianPhoneNumber::make('0400000000'),
        ]);

    $nonMatchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone' => AustralianPhoneNumber::make('0411111111'),
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
                'phone' => '0400',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $matchingIndividual->id)
        );
});

it('filters individuals by email', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $testOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane.smith@email.test',
        ]);

    $nonMatchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@email.test',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
                'email' => 'jane',
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $matchingIndividual->id)
        );
});

it('sorts individuals by full name', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $testOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $firstIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'a',
            'middle_name' => 'a',
            'last_name' => 'a',
        ]);

    $secondIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'a',
            'middle_name' => 'a',
            'last_name' => 'b',
        ]);

    $thirdIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'a',
            'middle_name' => 'b',
            'last_name' => 'a',
        ]);

    $fourthIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'b',
            'middle_name' => 'a',
            'last_name' => 'a',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->{0}->title->toBe('a a a')
            ->data->{1}->title->toBe('a a b')
            ->data->{2}->title->toBe('a b a')
            ->data->{3}->title->toBe('b a a')
        );
});

it('excludes archived individuals', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $testOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $activeIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Active',
            'last_name' => 'Person',
            'archived_at' => null,
        ]);

    $archivedIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Archived',
            'last_name' => 'Person',
            'archived_at' => now(),
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) use ($activeIndividual, $archivedIndividual) {
            $individualIds = collect($response->json('data'))->pluck('id');
            expect($individualIds)
                ->toContain((string) $activeIndividual->id)
                ->not->toContain((string) $archivedIndividual->id);
        });
});

it('paginates results with default page size', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $testOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    // Create enough individuals to trigger pagination
    $individuals = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->count(20)
        ->create();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['data', 'links', 'meta'])
            ->meta->toHaveKeys(['current_page', 'total', 'per_page', 'last_page'])
            ->meta->total->toBe(20)
            ->meta->current_page->toBe(1)
            ->data->toHaveCount(15)
        );
});

it('can return a second page of results', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $testOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    // Create 20 individuals to ensure we have a second page
    $individuals = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->count(20)
        ->sequence(fn ($sequence) => [
            'first_name' => sprintf('Person%02d', $sequence->index + 1),
            'last_name' => 'Test',
        ])
        ->create();

    // Get first page
    $firstPageResponse = actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
                'page' => 1,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->meta->current_page->toBe(1)
            ->meta->total->toBe(20)
            ->meta->last_page->toBe(2)
            ->data->toHaveCount(15)
        );

    // Get second page
    $secondPageResponse = actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
                'page' => 2,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->meta->current_page->toBe(2)
            ->meta->total->toBe(20)
            ->meta->last_page->toBe(2)
            ->data->toHaveCount(5)
        );

    // Verify different individuals are returned on each page
    $firstPageIds = collect($firstPageResponse->json('data'))->pluck('id');
    $secondPageIds = collect($secondPageResponse->json('data'))->pluck('id');

    expect($firstPageIds->intersect($secondPageIds))->toBeEmpty();
});

it('respects custom per_page parameter', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $testOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    // Create 10 individuals
    $individuals = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->count(10)
        ->create();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
                'per_page' => 5,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->meta->per_page->toBe(5)
            ->meta->total->toBe(10)
            ->meta->last_page->toBe(2)
            ->data->toHaveCount(5)
        );
});

it('maintains filters across paginated results', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $testOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    // Create individuals with specific first names to test filtering + pagination
    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->count(20)
        ->create([
            'first_name' => 'Jane',
            'last_name' => fn () => fake()->lastName(),
        ]);

    // Create some with different first names (should be filtered out)
    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->count(5)
        ->create([
            'first_name' => 'John',
            'last_name' => fn () => fake()->lastName(),
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.organisations.entity-structure.applicable-individuals', [
                'organisation' => $testOrganisation->id,
                'firstName' => 'Jane',
                'per_page' => 10,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) {
            // Should only return Janes (20 total), not Johns
            expect($response->json())
                ->meta->total->toBe(20)
                ->meta->last_page->toBe(2)
                ->data->toHaveCount(10);

            // Verify all returned items have first name Jane
            $titles = collect($response->json('data'))->pluck('title');
            $janeCount = $titles->filter(fn ($title) => str_starts_with($title, 'Jane'))->count();
            expect($janeCount)->toBe(10);
        });
});
