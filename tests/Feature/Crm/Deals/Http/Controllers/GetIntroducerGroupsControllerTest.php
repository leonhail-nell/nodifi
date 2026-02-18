<?php

declare(strict_types=1);

use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('returns introducer groups with organisations', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
            'legal_name' => 'Test Introducer Pty Ltd',
            'abn' => '12345678901',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-groups'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->groupId->toBe($introducerGroup->id)
            ->{0}->organisationId->toBe($organisation->id)
            ->{0}->name->toBe('Test Introducer Pty Ltd')
            ->{0}->abn->toBe('12345678901')
        );
});

it('returns introducer groups with individuals as sole traders', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $introducerUser = User::factory()->active()->create();
    $introducerUser->groups()->attach($introducerGroup);
    $introducerUser->defaultGroup()->associate($introducerGroup);
    $introducerUser->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'abn' => '98765432109',
        ]);

    $introducerUser->individuals()->attach($individual);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-groups'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->groupId->toBe($introducerGroup->id)
            ->{0}->individualId->toBe($individual->id)
            ->{0}->organisationId->toBe('')
            ->{0}->abn->toBe('98765432109')
        );
});

it('does not return introducer groups without organisations or individuals', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-groups'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(0)
        );
});

it('does not return introducer groups with archived organisations', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->archived()
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-groups'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(0)
        );
});

it('does not return introducer groups with archived individuals', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $introducerUser = User::factory()->active()->create();
    $introducerUser->groups()->attach($introducerGroup);
    $introducerUser->defaultGroup()->associate($introducerGroup);
    $introducerUser->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->archived()
        ->create();

    $introducerUser->individuals()->attach($individual);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-groups'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(0)
        );
});

it('does not return introducer groups from other broker groups', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $otherBrokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $otherBrokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    Organisation::factory()
        ->ownedByBrokerGroup($otherBrokerGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-groups'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(0)
        );
});

it('prefers organisation name over individual name', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
        'name' => 'Group Name',
    ]);

    $introducerUser = User::factory()->active()->create();
    $introducerUser->groups()->attach($introducerGroup);
    $introducerUser->defaultGroup()->associate($introducerGroup);
    $introducerUser->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    $introducerUser->individuals()->attach($individual);

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
            'legal_name' => 'Organisation Name Pty Ltd',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-groups'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->{0}->name->toBe('Organisation Name Pty Ltd')
        );
});

it('sorts results by name in descending order', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup1 = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $introducerGroup2 = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $introducerGroup3 = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'introducer_group_id' => $introducerGroup1->id,
            'legal_name' => 'Alpha Finance Pty Ltd',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'introducer_group_id' => $introducerGroup2->id,
            'legal_name' => 'Zulu Brokers Pty Ltd',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'introducer_group_id' => $introducerGroup3->id,
            'legal_name' => 'Bravo Lending Pty Ltd',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-groups'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(3)
            ->{0}->name->toBe('Alpha Finance Pty Ltd')
            ->{1}->name->toBe('Bravo Lending Pty Ltd')
            ->{2}->name->toBe('Zulu Brokers Pty Ltd')
        );
});
