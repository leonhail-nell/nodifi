<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('creates an introducer user', function () {
    $brokerGroup = Group::factory()->create([
        'crm' => Crm::NewCRM,
    ]);

    $introducerGroup = Group::factory()->create([
        'platform' => Platform::IntroducerPortal,
        'active' => true,
        'crm' => null,
    ]);

    $user = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    actingAs($user)
        ->postJson(route('api.v2.individuals.introducers.store', $individual), [
            'organisationId' => $organisation->id,
        ])
        ->assertSuccessful()
        ->assertJsonPath('id', $individual->refresh()->introducerUsers->first()->id);

    expect($individual->refresh()->introducerUsers)
        ->toHaveCount(1)
        ->get(0)->first_name->toBe($individual->first_name)
        ->get(0)->last_name->toBe($individual->last_name)
        ->get(0)->email->toBe($individual->email)
        ->get(0)->phone->toBe($individual->phone->value())
        ->get(0)->platform->toBe(Platform::IntroducerPortal->value)
        ->get(0)->active->toBe(0)
        ->get(0)->password->toBeNull()
        ->get(0)->default_group_id->toBe($introducerGroup->id)
        ->get(0)->groups->toHaveCount(1)
        ->get(0)->groups->get(0)->id->toBe($introducerGroup->id);
});

it('creates user settings with b2b enabled', function () {
    $brokerGroup = Group::factory()->create([
        'crm' => Crm::NewCRM,
    ]);

    $introducerGroup = Group::factory()->create([
        'platform' => Platform::IntroducerPortal,
        'active' => true,
        'crm' => null,
    ]);

    $user = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    actingAs($user)
        ->postJson(route('api.v2.individuals.introducers.store', $individual), [
            'organisationId' => $organisation->id,
        ])
        ->assertSuccessful()
        ->assertJsonPath('id', $individual->refresh()->introducerUsers->first()->id);

    $introducerUser = $individual->refresh()->introducerUsers->first();

    expect($introducerUser->userSetting)
        ->not->toBeNull()
        ->b2b->toBe(1)
        ->introducer->toBeOne();
});

it('allows multiple introducers to be added to the same individual', function () {
    $brokerGroup = Group::factory()->create([
        'crm' => Crm::NewCRM,
    ]);

    $introducerGroup1 = Group::factory()->create([
        'platform' => Platform::IntroducerPortal,
        'active' => true,
        'crm' => null,
    ]);

    $introducerGroup2 = Group::factory()->create([
        'platform' => Platform::IntroducerPortal,
        'active' => true,
        'crm' => null,
    ]);

    $user = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup1)
        ->create();

    $organisation2 = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup2)
        ->create();

    actingAs($user)
        ->postJson(route('api.v2.individuals.introducers.store', $individual), [
            'organisationId' => $organisation1->id,
        ])
        ->assertSuccessful();

    actingAs($user)
        ->postJson(route('api.v2.individuals.introducers.store', $individual), [
            'organisationId' => $organisation2->id,
        ])
        ->assertSuccessful();

    expect($individual->refresh()->introducerUsers)->toHaveCount(2);
});

it('fails when organisationId is missing', function () {
    $brokerGroup = Group::factory()->create([
        'crm' => Crm::NewCRM,
    ]);

    $user = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    actingAs($user)
        ->postJson(route('api.v2.individuals.introducers.store', $individual), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['organisationId']);
});

it('fails when organisationId does not exist', function () {
    $brokerGroup = Group::factory()->create([
        'crm' => Crm::NewCRM,
    ]);

    $user = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    actingAs($user)
        ->postJson(route('api.v2.individuals.introducers.store', $individual), [
            'organisationId' => '999999999999999999',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['organisationId']);
});

it('fails when organisation has no introducer group', function () {
    $brokerGroup = Group::factory()->create([
        'crm' => Crm::NewCRM,
    ]);

    $user = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'introducer_group_id' => null,
        ]);

    actingAs($user)
        ->postJson(route('api.v2.individuals.introducers.store', $individual), [
            'organisationId' => $organisation->id,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['organisationId']);
});

it('fails when organisation is not owned by users broker group', function () {
    $brokerGroup = Group::factory()->create([
        'crm' => Crm::NewCRM,
    ]);

    $otherBrokerGroup = Group::factory()->create([
        'crm' => Crm::NewCRM,
    ]);

    $introducerGroup = Group::factory()->create([
        'platform' => Platform::IntroducerPortal,
        'active' => true,
        'crm' => null,
    ]);

    $user = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($otherBrokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    actingAs($user)
        ->postJson(route('api.v2.individuals.introducers.store', $individual), [
            'organisationId' => $organisation->id,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['organisationId']);
});

it('fails when organisation is not an introducer group', function () {
    $brokerGroup = Group::factory()->create([
        'crm' => Crm::NewCRM,
    ]);

    $introducerGroup = Group::factory()->create([
        'platform' => Platform::Afx,
        'active' => true,
        'crm' => null,
    ]);

    $user = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    actingAs($user)
        ->postJson(route('api.v2.individuals.introducers.store', $individual), [
            'organisationId' => $organisation->id,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['organisationId']);
});

it('fails when a user already exists for this organisation and individual', function () {
    $brokerGroup = Group::factory()->create([
        'crm' => Crm::NewCRM,
    ]);

    $introducerGroup = Group::factory()->create([
        'platform' => Platform::IntroducerPortal,
        'active' => true,
        'crm' => null,
    ]);

    $user = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $introducerUser = User::factory()
        ->for($introducerGroup, 'defaultGroup')
        ->hasAttached($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'platform' => Platform::IntroducerPortal,
            'active' => false,
            'password' => null,
        ]);

    $individual->introducerUsers()->attach($introducerUser);

    actingAs($user)
        ->postJson(route('api.v2.individuals.introducers.store', $individual), [
            'organisationId' => $organisation->id,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['individual']);
});

it('handles individuals with null phone numbers', function () {
    $brokerGroup = Group::factory()->create([
        'crm' => Crm::NewCRM,
    ]);

    $introducerGroup = Group::factory()->create([
        'platform' => Platform::IntroducerPortal,
        'active' => true,
        'crm' => null,
    ]);

    $user = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'phone' => null,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    actingAs($user)
        ->postJson(route('api.v2.individuals.introducers.store', $individual), [
            'organisationId' => $organisation->id,
        ])
        ->assertSuccessful()
        ->assertJsonPath('id', $individual->refresh()->introducerUsers->first()->id);

    $introducerUser = $individual->refresh()->introducerUsers->first();

    expect($introducerUser->phone)->toBeNull();
});
