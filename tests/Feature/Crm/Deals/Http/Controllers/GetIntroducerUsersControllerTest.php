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

it('returns users from an introducer group with an organisation', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $introducerUser = User::factory()->active()->create([
        'first_name' => 'John',
        'last_name' => 'Introducer',
    ]);
    $introducerUser->groups()->attach($introducerGroup);

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-users', [
            'groupId' => $introducerGroup->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->{0}->userId->toBe($introducerUser->id)
            ->{0}->name->toBe('John Introducer')
            ->{0}->email->toBe($introducerUser->email)
        );
});

it('returns users from a sole trader introducer group', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $introducerUser = User::factory()->active()->create([
        'first_name' => 'Jane',
        'last_name' => 'SoleTrader',
    ]);
    $introducerUser->groups()->attach($introducerGroup);

    $introducerUser->userSetting->update([
        'introducer_email' => 'introduceremail@nodifi.test',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Jane',
            'middle_name' => 'Individual',
            'last_name' => 'SoleTrader',
        ]);
    $introducerUser->individuals()->attach($individual);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-users', [
            'groupId' => $introducerGroup->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->{0}->userId->toBe($introducerUser->id)
            ->{0}->individualId->toBe($individual->id)
            ->{0}->name->toBe('Jane Individual SoleTrader')
            ->{0}->email->toBe('introduceremail@nodifi.test')
        );
});

it('returns empty array when group is not a partner', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $nonPartnerGroup = Group::factory()->create();

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-users', [
            'groupId' => $nonPartnerGroup->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toBeEmpty()
        );
});

it('validates groupId must exist', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-users', [
            'groupId' => 'non-existent-id',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['groupId']);
});

it('validates groupId is required', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-users'))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['groupId']);
});

it('returns multiple users sorted by name in descending order', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $userA = User::factory()->active()->create([
        'first_name' => 'Alice',
        'last_name' => 'Adams',
    ]);
    $userA->groups()->attach($introducerGroup);

    $userB = User::factory()->active()->create([
        'first_name' => 'Bob',
        'last_name' => 'Brown',
    ]);
    $userB->groups()->attach($introducerGroup);

    $userC = User::factory()->active()->create([
        'first_name' => 'Charlie',
        'last_name' => 'Clark',
    ]);
    $userC->groups()->attach($introducerGroup);

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-users', [
            'groupId' => $introducerGroup->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->{0}->name->toBe('Alice Adams')
            ->{1}->name->toBe('Bob Brown')
            ->{2}->name->toBe('Charlie Clark')
        );
});

it('excludes users from archived organisations', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $activeUser = User::factory()->active()->create([
        'first_name' => 'Active',
        'last_name' => 'User',
    ]);
    $activeUser->groups()->attach($introducerGroup);

    $archivedUser = User::factory()->active()->create([
        'first_name' => 'Archived',
        'last_name' => 'User',
    ]);
    $archivedUser->groups()->attach($introducerGroup);

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->archived()
        ->create([
            'introducer_group_id' => $introducerGroup->id,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-users', [
            'groupId' => $introducerGroup->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(2)
        );
});

it('returns sole trader group when it has at least one user with a valid individual', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $activeUser = User::factory()->active()->create([
        'first_name' => 'Active',
        'last_name' => 'SoleTrader',
    ]);
    $activeUser->groups()->attach($introducerGroup);
    $activeIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();
    $activeUser->individuals()->attach($activeIndividual);

    $userWithArchivedIndividual = User::factory()->active()->create([
        'first_name' => 'User',
        'last_name' => 'WithArchived',
    ]);
    $userWithArchivedIndividual->groups()->attach($introducerGroup);
    $archivedIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->archived()
        ->create();
    $userWithArchivedIndividual->individuals()->attach($archivedIndividual);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-users', [
            'groupId' => $introducerGroup->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(2)
        );
});

it('returns empty array for sole trader group with only archived individuals', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $user = User::factory()->active()->create();
    $user->groups()->attach($brokerGroup);
    $user->defaultGroup()->associate($brokerGroup);
    $user->save();

    $introducerGroup = Group::factory()->create([
        'destination_group_id' => $brokerGroup->id,
        'platform' => Platform::IntroducerPortal,
    ]);

    $userWithArchivedIndividual = User::factory()->active()->create();
    $userWithArchivedIndividual->groups()->attach($introducerGroup);
    $archivedIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->archived()
        ->create();
    $userWithArchivedIndividual->individuals()->attach($archivedIndividual);

    actingAs($user)
        ->getJson(route('api.v2.deals.introducer-users', [
            'groupId' => $introducerGroup->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toBeEmpty()
        );
});
