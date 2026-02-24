<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds\Business;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('returns applicable organisations for an individual', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'Test Company Pty Ltd',
            'business_name' => 'Test Business',
            'abn' => '12345678901',
            'acn' => '123456789',
            'kind_id' => Business::company()->value,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers.applicable-organisations', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($organisation->id)
            ->data->{0}->title->toBe('Test Company Pty Ltd')
            ->data->{0}->subtitles->toBeArray()
            ->data->{0}->subtitles->toContain('Company', 'ABN 12 345 678 901', 'ACN 123 456 789')
        );
});

it('excludes organisations already attached to the individual via introducer users', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $attachedOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'Attached Company',
        ]);

    $notAttachedOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'Available Company',
        ]);

    $introducerUser = User::factory()->create();
    $introducerUser->defaultGroup()->associate($attachedOrganisation->introducerGroup)->save();
    $introducerUser->groups()->save($attachedOrganisation->introducerGroup);
    $individual->introducerUsers()->attach($introducerUser->id);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers.applicable-organisations', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($notAttachedOrganisation->id)
            ->data->{0}->title->toBe('Available Company')
        );
});

it('excludes archived organisations', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $activeOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'Active Company',
        ]);

    $archivedOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->archived()
        ->create([
            'legal_name' => 'Archived Company',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers.applicable-organisations', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($activeOrganisation->id)
        );
});

it('excludes organisations with inactive introducer groups', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $activeOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'Active Introducer Company',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup(Group::factory()->introducer()->inactive()->create())
        ->create([
            'legal_name' => 'Inactive Introducer Company',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers.applicable-organisations', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($activeOrganisation->id)
        );
});

it('only includes organisations with introducer groups on introducer portal platform', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $introducerPortalOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'Introducer Portal Company',
        ]);

    $nonIntroducerOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Non Introducer Company',
        ]);

    $afxIntroducerOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup(Group::factory()->afx()->create())
        ->create([
            'legal_name' => 'Non Introducer Company',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers.applicable-organisations', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($introducerPortalOrganisation->id)
        );
});

it('filters organisations by name', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $matchingOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'Acme Corporation',
        ]);

    $nonMatchingOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'XYZ Company',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers.applicable-organisations', [
            'individual' => $individual->id,
            'filter' => 'Acme',
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($matchingOrganisation->id)
        );
});

it('orders organisations by legal name', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $organisationC = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'Charlie Company',
        ]);

    $organisationA = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'Alpha Company',
        ]);

    $organisationB = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'Bravo Company',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers.applicable-organisations', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(3)
            ->data->{0}->id->toBe($organisationA->id)
            ->data->{1}->id->toBe($organisationB->id)
            ->data->{2}->id->toBe($organisationC->id)
        );
});

it('orders organisations by business name when legal name is null', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $organisationWithLegalName = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => 'Legal Company',
            'business_name' => null,
        ]);

    $organisationWithBusinessName = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create([
            'legal_name' => null,
            'business_name' => 'Business Company',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers.applicable-organisations', [
            'individual' => $individual->id,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(2)
            ->data->{0}->id->toBe($organisationWithBusinessName->id)
            ->data->{1}->id->toBe($organisationWithLegalName->id)
        );
});

it('paginates results', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    Organisation::factory()
        ->count(15)
        ->ownedByBrokerGroup($group)
        ->introducesAsGroup()
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers.applicable-organisations', [
            'individual' => $individual->id,
            'per_page' => 10,
            'page' => 1,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(10)
            ->meta->total->toBe(15)
            ->meta->current_page->toBe(1)
            ->meta->last_page->toBe(2)
        );

    actingAs($user)
        ->getJson(route('api.v2.individuals.introducers.applicable-organisations', [
            'individual' => $individual->id,
            'per_page' => 10,
            'page' => 2,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(5)
            ->meta->current_page->toBe(2)
        );
});
