<?php

declare(strict_types=1);

use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

it('rejects non-nodifi users', function () {
    $user = User::factory()->introducer()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
            ]),
        )
        ->assertForbidden();
});

it('rejects users without NewCRM access', function () {
    $user = User::factory()->nodifi()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
            ]),
        )
        ->assertForbidden();
});

it('can get applicable organisations for application group', function () {
    $user = User::factory()->newcrm()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Test Company Pty Ltd',
            'business_name' => 'Test Business',
            'abn' => '12345678901',
            'acn' => '123456789',
            'kind_id' => BusinessKind::company()->value,
        ]);

    $organisation2 = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Another Partnership',
            'business_name' => null,
            'abn' => '98765432109',
            'kind_id' => BusinessKind::partnership()->value,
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
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(2)
            ->data->{0}->id->toBeString()
            ->data->{0}->title->toBeString()
            ->data->{0}->subtitles->toBeArray()
        );
});

it('filters organisations by entity name', function () {
    $user = User::factory()->newcrm()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    $matchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Test Company Pty Ltd',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Different Business Name',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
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

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    $companyOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Company Pty Ltd',
            'kind_id' => BusinessKind::company()->value,
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Partnership Business',
            'kind_id' => BusinessKind::partnership()->value,
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
                'entityType' => BusinessKind::company()->value,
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

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    $matchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Test Company',
            'abn' => '12345678901',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Other Company',
            'abn' => '98765432109',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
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

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    $matchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Test Company',
            'acn' => '123456789',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Other Company',
            'acn' => '987654321',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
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

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    $discretionaryOrg = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->trust()
        ->create([
            'legal_name' => 'Discretionary Trust',
            'trust_type' => TrustType::DiscretionaryTrust,
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->trust()
        ->create([
            'legal_name' => 'Unit Trust',
            'trust_type' => TrustType::UnitTrust,
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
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

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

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

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
            ]),
        )
        ->assertOk()
        ->tap(function ($response) use ($activeOrg, $archivedOrg) {
            $orgIds = collect($response->json('data'))->pluck('id');
            expect($orgIds)
                ->toContain((string) $activeOrg->id)
                ->not->toContain((string) $archivedOrg->id);
        });
});

it('validates entity type parameter', function () {
    $user = User::factory()->newcrm()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
                'entityType' => 'invalid_type',
            ]),
        )
        ->assertStatus(422)
        ->assertJsonValidationErrors(['entityType']);
});

it('paginates results with default page size', function () {
    $user = User::factory()->newcrm()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->count(20)
        ->create();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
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

it('respects custom per_page parameter', function () {
    $user = User::factory()->newcrm()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->count(10)
        ->create();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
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

it('includes all organisations without self-exclusion', function () {
    $user = User::factory()->newcrm()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $business = Business::factory()->primaryCompanyBusiness()->create();
    $application->businesses()->save($business);

    $org1 = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['legal_name' => 'Organisation A']);

    $org2 = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['legal_name' => 'Organisation B']);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.businesses.applicable-organisations', [
                'application' => $application->guid,
                'business' => $business->id,
            ]),
        )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(2)
        );
});
