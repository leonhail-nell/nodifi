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

it('returns individuals from owning broker group that are not attached to introducer group users', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $broker = User::factory()->grouped($brokerGroup)->create([
        'default_group_id' => $brokerGroup->id,
    ]);

    $introducerGroup = Group::factory()->afx()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Jane',
            'middle_name' => null,
            'last_name' => 'Smith',
            'email' => 'jane.smith@email.test',
            'phone' => AustralianPhoneNumber::make('0400000000'),
        ]);

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'last_name' => 'Doe',
            'email' => 'john.doe@email.test',
            'phone' => AustralianPhoneNumber::make('0411111111'),
        ]);

    $introducerUser = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $introducerUser->groups()->attach($introducerGroup);

    $attachedIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Bob',
            'last_name' => 'Johnson',
        ]);

    $introducerUser->individuals()->attach($attachedIndividual);

    actingAs($broker)
        ->getJson(route('api.v2.organisations.introducers.applicable-individuals', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(2)
            ->data->{0}->id->toBe((string) $individual1->id)
            ->data->{0}->title->toBe('Jane Smith')
            ->data->{0}->subtitles->toBeArray()
            ->data->{0}->subtitles->toContain('0400 000 000', 'jane.smith@email.test')
            ->data->{1}->id->toBe((string) $individual2->id)
            ->data->{1}->title->toBe('John Doe')
        );
});

it('excludes individuals from other broker groups', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $otherBrokerGroup = Group::factory()->newcrm()->create();
    $broker = User::factory()->grouped($brokerGroup)->create([
        'default_group_id' => $brokerGroup->id,
    ]);

    $introducerGroup = Group::factory()->afx()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    // Create individual in broker group
    $individualInBrokerGroup = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['first_name' => 'Broker', 'last_name' => 'Group']);

    // Create individual in other broker group
    $individualInOtherGroup = Individual::factory()
        ->ownedByBrokerGroup($otherBrokerGroup)
        ->create(['first_name' => 'Other', 'last_name' => 'Group']);

    actingAs($broker)
        ->getJson(route('api.v2.organisations.introducers.applicable-individuals', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(function ($response) use ($individualInBrokerGroup, $individualInOtherGroup) {
            $individualIds = collect($response->json('data'))->pluck('id');

            expect($individualIds)
                ->toContain((string) $individualInBrokerGroup->id)
                ->not->toContain((string) $individualInOtherGroup->id);
        });
});

it('filters individuals by name using filter parameter', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $broker = User::factory()->grouped($brokerGroup)->create([
        'default_group_id' => $brokerGroup->id,
    ]);

    $introducerGroup = Group::factory()->afx()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

    $nonMatchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

    actingAs($broker)
        ->getJson(route('api.v2.organisations.introducers.applicable-individuals', [
            'organisation' => $organisation->id,
            'filter' => 'Jane',
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe((string) $matchingIndividual->id)
        );
});

it('excludes archived individuals', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $broker = User::factory()->grouped($brokerGroup)->create([
        'default_group_id' => $brokerGroup->id,
    ]);

    $introducerGroup = Group::factory()->afx()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $activeIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Active',
            'last_name' => 'Person',
            'archived_at' => null,
        ]);

    $archivedIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Archived',
            'last_name' => 'Person',
            'archived_at' => now(),
        ]);

    actingAs($broker)
        ->getJson(route('api.v2.organisations.introducers.applicable-individuals', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(function ($response) use ($activeIndividual, $archivedIndividual) {
            $individualIds = collect($response->json('data'))->pluck('id');

            expect($individualIds)
                ->toContain((string) $activeIndividual->id)
                ->not->toContain((string) $archivedIndividual->id);
        });
});

it('sorts individuals by first name then last name', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $broker = User::factory()->grouped($brokerGroup)->create([
        'default_group_id' => $brokerGroup->id,
    ]);

    $introducerGroup = Group::factory()->afx()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Alice',
            'middle_name' => null,
            'last_name' => 'Smith',
        ]);

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Alice',
            'middle_name' => null,
            'last_name' => 'Jones',
        ]);

    $individual3 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Bob',
            'middle_name' => null,
            'last_name' => 'Anderson',
        ]);

    actingAs($broker)
        ->getJson(route('api.v2.organisations.introducers.applicable-individuals', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->{0}->title->toBe('Alice Jones')
            ->data->{1}->title->toBe('Alice Smith')
            ->data->{2}->title->toBe('Bob Anderson')
        );
});

it('paginates results with default page size', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $broker = User::factory()->grouped($brokerGroup)->create([
        'default_group_id' => $brokerGroup->id,
    ]);

    $introducerGroup = Group::factory()->afx()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    // Create 20 individuals to trigger pagination
    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->count(20)
        ->create();

    actingAs($broker)
        ->getJson(route('api.v2.organisations.introducers.applicable-individuals', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveKeys(['data', 'links', 'meta'])
            ->meta->toHaveKeys(['current_page', 'total', 'per_page', 'last_page'])
            ->meta->total->toBe(20)
            ->meta->current_page->toBe(1)
            ->data->toHaveCount(15)
        );
});

it('returns not found when organisation has no introducer group', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $broker = User::factory()->grouped($brokerGroup)->create([
        'default_group_id' => $brokerGroup->id,
    ]);

    // Organisation with no introducer group
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['introducer_group_id' => null]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['first_name' => 'Test', 'last_name' => 'Person']);

    actingAs($broker)
        ->getJson(route('api.v2.organisations.introducers.applicable-individuals', [
            'organisation' => $organisation->id,
        ]))
        ->assertNotFound();
});

it('returns correct response structure for each individual', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $broker = User::factory()->grouped($brokerGroup)->create([
        'default_group_id' => $brokerGroup->id,
    ]);

    $introducerGroup = Group::factory()->afx()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Jane',
            'middle_name' => 'Marie',
            'last_name' => 'Smith',
            'email' => 'jane.smith@email.test',
            'phone' => AustralianPhoneNumber::make('0400123456'),
        ]);

    actingAs($broker)
        ->getJson(route('api.v2.organisations.introducers.applicable-individuals', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->{0}->id->toBe((string) $individual->id)
            ->data->{0}->id->toBeString()
            ->data->{0}->title->toBe('Jane Marie Smith')
            ->data->{0}->title->toBeString()
            ->data->{0}->subtitles->toBeArray()
            ->data->{0}->subtitles->toHaveCount(2)
            ->data->{0}->subtitles->{0}->toBe('0400 123 456')
            ->data->{0}->subtitles->{1}->toBe('jane.smith@email.test')
        );
});

it('handles individuals with preferred name in display', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $broker = User::factory()->grouped($brokerGroup)->create([
        'default_group_id' => $brokerGroup->id,
    ]);

    $introducerGroup = Group::factory()->afx()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Jonathan',
            'middle_name' => null,
            'preferred_name' => 'Jon',
            'last_name' => 'Smith',
        ]);

    actingAs($broker)
        ->getJson(route('api.v2.organisations.introducers.applicable-individuals', [
            'organisation' => $organisation->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->{0}->title->toBe('Jonathan (Jon) Smith')
        );
});
