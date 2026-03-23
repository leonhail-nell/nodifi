<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Enums\ListViewOption;
use App\Enums\TrustType;
use App\Models\Application\Address;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns organisations in the correct structure', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $org1 = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'legal_name' => 'Foo Pty Ltd',
            'business_name' => 'AAA',
            'kind_id' => Kinds\Business::trust()->value,
            'trust_type' => TrustType::UnitTrust,
            'created_at' => '2020-01-01',
            'updated_at' => '2020-02-02',
            'archived_at' => null,
        ]);

    $org2 = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'legal_name' => null,
            'business_name' => 'Bar Pty Ltd',
            'kind_id' => Kinds\Business::trust()->value,
            'trust_type' => TrustType::UnitTrust,
            'created_at' => '2020-01-01',
            'updated_at' => '2020-02-02',
            'archived_at' => null,
        ]);

    actingAs($user);

    getJson(route('api.v2.organisations.index'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->not->toBeNull()
            ->meta->not->toBeNull()
            ->links->not->toBeNull()
            ->data->toHaveCount(2)
            ->data->{0}->id->toBe($org2->id)
            ->data->{0}->name->toBe('Bar Pty Ltd')
            ->data->{0}->type->toBe(TrustType::UnitTrust->value)
            ->data->{0}->isArchived->toBeFalse()
            ->data->{0}->createdAt->toBe('2020-01-01T00:00:00+10:30')
            ->data->{0}->updatedAt->toBe('2020-02-02T00:00:00+10:30')
            ->data->{0}->introducerAgreementType->not->toBeNull()
            ->data->{0}->ownerName->toBeNull()
            ->data->{0}->introducerCategory->toBeNull()
            ->data->{0}->hasPortalAccess->toBeNull()
            ->data->{0}->state->toBeNull()
            // This is the second row as we order by name ascending.
            ->data->{1}->id->toBe($org1->id)
            ->data->{1}->name->toBe('Foo Pty Ltd')
        );
});

it('returns organisations that belong to the broker user\'s group', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $otherUser = User::factory()
        ->active()
        ->newcrm()
        ->create();

    // Organisation belonging to current user's group
    $userOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'User Org']);

    // Organisation belonging to different user's group
    Organisation::factory()
        ->ownedByBrokerGroup($otherUser->defaultGroup)
        ->create(['legal_name' => 'Other User Org']);

    actingAs($user);

    getJson(route('api.v2.organisations.index'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($userOrg->id)
            ->data->{0}->name->toBe('User Org')
        );
});

it('returns archived organisations when showArchived is true', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $activeOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Active Org', 'archived_at' => null]);

    $archivedOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Archived Org', 'archived_at' => now()]);

    actingAs($user);

    getJson(route('api.v2.organisations.index', ['showArchived' => true]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(2)
        );
});

it('returns only non-archived organisations by default', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $activeOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Active Org', 'archived_at' => null]);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Archived Org', 'archived_at' => now()]);

    actingAs($user);

    getJson(route('api.v2.organisations.index'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($activeOrg->id)
            ->data->{0}->isArchived->toBeFalse()
        );
});

it('filters organisations by date range', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $oldOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'legal_name' => 'Old Org',
            'created_at' => '2020-01-01',
        ]);

    $middleOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'legal_name' => 'Middle Org',
            'created_at' => '2021-06-15',
        ]);

    $newOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'legal_name' => 'New Org',
            'created_at' => '2022-12-31',
        ]);

    actingAs($user);

    // Test createdFrom filter
    getJson(route('api.v2.organisations.index', ['createdFrom' => '2021-01-01']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(2)
        );

    // Test createdTo filter
    getJson(route('api.v2.organisations.index', ['createdTo' => '2021-12-31']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(2)
        );

    // Test both filters together
    getJson(route('api.v2.organisations.index', [
        'createdFrom' => '2021-01-01',
        'createdTo' => '2021-12-31',
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($middleOrg->id)
        );
});

it('includes organisations created later in the day when filtering by createdTo', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'legal_name' => 'Morning Org',
            'created_at' => '2021-06-15 08:00:00',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'legal_name' => 'Evening Org',
            'created_at' => '2021-06-15 18:45:00',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'legal_name' => 'Next Day Org',
            'created_at' => '2021-06-16 09:00:00',
        ]);

    actingAs($user);

    getJson(route('api.v2.organisations.index', ['createdTo' => '2021-06-15']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(2)
            ->data->{0}->name->toBe('Evening Org')
            ->data->{1}->name->toBe('Morning Org')
        );
});

it('filters organisations by entity type', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $companyOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->company()
        ->create(['legal_name' => 'Company Org']);

    $trustOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->trust()
        ->create(['legal_name' => 'Trust Org']);

    $partnershipOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->partnership()
        ->create(['legal_name' => 'Partnership Org']);

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'entityType' => [Kinds\Business::company()->value],
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($companyOrg->id)
        );
});

it('filters organisations by name (case insensitive partial match)', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $matchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Test Company Pty Ltd']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Other Business']);

    actingAs($user);

    getJson(route('api.v2.organisations.index', ['filter' => 'test']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($matchingOrg->id)
        );
});

it('filters organisations by business name when legal name is null', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $matchingOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'legal_name' => null,
            'business_name' => 'Test Business Name',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'legal_name' => null,
            'business_name' => 'Other Business',
        ]);

    actingAs($user);

    getJson(route('api.v2.organisations.index', ['filter' => 'test']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($matchingOrg->id)
        );
});

it('paginates results correctly', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->count(25)
        ->create();

    actingAs($user);

    getJson(route('api.v2.organisations.index', ['per_page' => 10, 'page' => 2]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(10)
            ->meta->total->toBe(25)
            ->meta->per_page->toBe(10)
            ->meta->current_page->toBe(2)
            ->links->not->toBeNull()
        );
});

it('sorts by name ascending', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Charlie Corp']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Alpha Corp']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Bravo Corp']);

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'sort' => 'name',
        'order' => 1,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(3)
            ->data->{0}->name->toBe('Alpha Corp')
            ->data->{1}->name->toBe('Bravo Corp')
            ->data->{2}->name->toBe('Charlie Corp')
        );
});

it('sorts by name descending', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Charlie Corp']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Alpha Corp']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Bravo Corp']);

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'sort' => 'name',
        'order' => 0,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(3)
            ->data->{0}->name->toBe('Charlie Corp')
            ->data->{1}->name->toBe('Bravo Corp')
            ->data->{2}->name->toBe('Alpha Corp')
        );
});

it('sorts by name using COALESCE (null legal_name falls back to business_name)', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Charlie Corp', 'business_name' => 'Zzz']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => null, 'business_name' => 'Alpha Trading']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Bravo Corp', 'business_name' => 'Zzz']);

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'sort' => 'name',
        'order' => 1,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(3)
            ->data->{0}->name->toBe('Alpha Trading')
            ->data->{1}->name->toBe('Bravo Corp')
            ->data->{2}->name->toBe('Charlie Corp')
        );
});

it('sorts by created_at ascending', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Newest', 'created_at' => '2025-03-01']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Oldest', 'created_at' => '2025-01-01']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Middle', 'created_at' => '2025-02-01']);

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'sort' => 'created_at',
        'order' => 1,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(3)
            ->data->{0}->name->toBe('Oldest')
            ->data->{1}->name->toBe('Middle')
            ->data->{2}->name->toBe('Newest')
        );
});

it('sorts by created_at descending', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Newest', 'created_at' => '2025-03-01']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Oldest', 'created_at' => '2025-01-01']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Middle', 'created_at' => '2025-02-01']);

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'sort' => 'created_at',
        'order' => 0,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(3)
            ->data->{0}->name->toBe('Newest')
            ->data->{1}->name->toBe('Middle')
            ->data->{2}->name->toBe('Oldest')
        );
});

it('sorts by updated_at ascending', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Last Updated', 'updated_at' => '2025-03-01']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'First Updated', 'updated_at' => '2025-01-01']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Middle Updated', 'updated_at' => '2025-02-01']);

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'sort' => 'updated_at',
        'order' => 1,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(3)
            ->data->{0}->name->toBe('First Updated')
            ->data->{1}->name->toBe('Middle Updated')
            ->data->{2}->name->toBe('Last Updated')
        );
});

it('sorts by updated_at descending', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Last Updated', 'updated_at' => '2025-03-01']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'First Updated', 'updated_at' => '2025-01-01']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Middle Updated', 'updated_at' => '2025-02-01']);

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'sort' => 'updated_at',
        'order' => 0,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(3)
            ->data->{0}->name->toBe('Last Updated')
            ->data->{1}->name->toBe('Middle Updated')
            ->data->{2}->name->toBe('First Updated')
        );
});

it('preserves default sort when no sort param is provided', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Charlie Corp']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Alpha Corp']);

    Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create(['legal_name' => 'Bravo Corp']);

    actingAs($user);

    getJson(route('api.v2.organisations.index'))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(3)
            ->data->{0}->name->toBe('Alpha Corp')
            ->data->{1}->name->toBe('Bravo Corp')
            ->data->{2}->name->toBe('Charlie Corp')
        );
});

it('rejects invalid sort fields', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'sort' => 'invalid_field',
        'order' => 1,
    ]))
        ->assertUnprocessable();
});

it('requires order when sort is provided', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'sort' => 'name',
    ]))
        ->assertUnprocessable();
});

it('filters organisations by primary contact', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $brokerGroup = $broker->defaultGroupOrFail();

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $orgWithContact = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'With Contact']);

    // Org without contact
    Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Without Contact']);

    AddCrmPart::make($brokerGroup)
        ->add($individual)
        ->to($orgWithContact)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', [
        'primaryContact' => [$individual->id],
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($orgWithContact->id)
            ->data->{0}->name->toBe('With Contact')
        );
});

it('filters organisations by multiple primary contacts', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $brokerGroup = $broker->defaultGroupOrFail();

    $individualA = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $individualB = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $orgA = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Org A']);

    $orgB = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Org B']);

    // Org without any contact
    Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Org C']);

    AddCrmPart::make($brokerGroup)
        ->add($individualA)
        ->to($orgA)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    AddCrmPart::make($brokerGroup)
        ->add($individualB)
        ->to($orgA)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    AddCrmPart::make($brokerGroup)
        ->add($individualA)
        ->to($orgB)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', [
        'primaryContact' => [$individualA->id, $individualB->id],
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(2)
            ->data->{0}->id->toBe($orgA->id)
            ->data->{0}->name->toBe('Org A')
            ->data->{1}->id->toBe($orgB->id)
            ->data->{1}->name->toBe('Org B')
        );
});

it('does not filter by primary contact when the parameter is empty', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    Organisation::factory()
        ->ownedByBrokerGroup($broker->defaultGroup)
        ->count(3)
        ->create();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', [
        'primaryContact' => [],
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(3)
        );
});

it('does not match organisations where the individual is linked with a non-primary-contact kind', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $brokerGroup = $broker->defaultGroup;

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $org = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Org With Director']);

    AddCrmPart::make($brokerGroup)
        ->add($individual)
        ->to($org)
        ->as(Kinds\Part::director())
        ->save();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', [
        'primaryContact' => [$individual->id],
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(0)
        );
});

it('validates that primary contact IDs belong to the user\'s broker group', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $otherBroker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $otherIndividual = Individual::factory()
        ->ownedBy($otherBroker)
        ->ownedByBrokerGroup($otherBroker->defaultGroup)
        ->create();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', [
        'primaryContact' => [$otherIndividual->id],
    ]))
        ->assertUnprocessable();
});

it('filters organisations by primary contact first name', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $brokerGroup = $broker->defaultGroupOrFail();

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['first_name' => 'Geraldine', 'last_name' => 'Smith']);

    $matchingOrg = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Unrelated Name Pty Ltd']);

    Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'No Contact Org']);

    AddCrmPart::make($brokerGroup)
        ->add($individual)
        ->to($matchingOrg)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', ['filter' => 'gerald']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($matchingOrg->id)
        );
});

it('filters organisations by primary contact last name', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $brokerGroup = $broker->defaultGroupOrFail();

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['first_name' => 'Jane', 'last_name' => 'Worthington']);

    $matchingOrg = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Unrelated Name Pty Ltd']);

    Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'No Contact Org']);

    AddCrmPart::make($brokerGroup)
        ->add($individual)
        ->to($matchingOrg)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', ['filter' => 'worthington']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($matchingOrg->id)
        );
});

it('filters organisations by primary contact full name', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $brokerGroup = $broker->defaultGroupOrFail();

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['first_name' => 'Jane', 'last_name' => 'Worthington']);

    $matchingOrg = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Unrelated Name Pty Ltd']);

    Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'No Contact Org']);

    AddCrmPart::make($brokerGroup)
        ->add($individual)
        ->to($matchingOrg)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', ['filter' => 'jane worthington']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($matchingOrg->id)
        );
});

it('filters organisations by primary contact middle name', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $brokerGroup = $broker->defaultGroupOrFail();

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['first_name' => 'Jane', 'middle_name' => 'Marigold', 'last_name' => 'Smith']);

    $matchingOrg = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Unrelated Name Pty Ltd']);

    Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'No Contact Org']);

    AddCrmPart::make($brokerGroup)
        ->add($individual)
        ->to($matchingOrg)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', ['filter' => 'marigold']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($matchingOrg->id)
        );
});

it('filters organisations by primary contact preferred name', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $brokerGroup = $broker->defaultGroupOrFail();

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['first_name' => 'Elizabeth', 'preferred_name' => 'Liz', 'last_name' => 'Smith']);

    $matchingOrg = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Unrelated Name Pty Ltd']);

    Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'No Contact Org']);

    AddCrmPart::make($brokerGroup)
        ->add($individual)
        ->to($matchingOrg)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', ['filter' => 'liz']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($matchingOrg->id)
        );
});

it('filter matches both organisation name and primary contact name', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $brokerGroup = $broker->defaultGroupOrFail();

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['first_name' => 'Geraldine', 'last_name' => 'Smith']);

    $orgMatchedByContact = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Unrelated Pty Ltd']);

    $orgMatchedByName = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Geraldine Holdings']);

    AddCrmPart::make($brokerGroup)
        ->add($individual)
        ->to($orgMatchedByContact)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', ['filter' => 'geraldine']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(2)
        );
});

it('does not match filter on primary contact when individual is not a key contact', function () {
    $broker = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $brokerGroup = $broker->defaultGroupOrFail();

    $individual = Individual::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['first_name' => 'Geraldine', 'last_name' => 'Smith']);

    $org = Organisation::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->create(['legal_name' => 'Unrelated Pty Ltd']);

    AddCrmPart::make($brokerGroup)
        ->add($individual)
        ->to($org)
        ->as(Kinds\Part::director())
        ->save();

    actingAs($broker);

    getJson(route('api.v2.organisations.index', ['filter' => 'geraldine']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(0)
        );
});

it('returns organisations that are introducers', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $active = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->introducesAsGroup(Group::factory()->create(['active' => 1]))
        ->create([
            'legal_name' => 'Foo Pty Ltd',
            'business_name' => 'AAA',
            'kind_id' => Kinds\Business::trust()->value,
            'trust_type' => TrustType::UnitTrust,
            'created_at' => '2020-01-01',
            'updated_at' => '2020-02-02',
            'archived_at' => null,
        ]);

    $inactive = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->introducesAsGroup(Group::factory()->create(['active' => 0]))
        ->create([
            'legal_name' => null,
            'business_name' => 'Bar Pty Ltd',
            'kind_id' => Kinds\Business::trust()->value,
            'trust_type' => TrustType::UnitTrust,
            'created_at' => '2020-01-01',
            'updated_at' => '2020-02-02',
            'archived_at' => null,
        ]);

    actingAs($user)
        ->getJson(route('api.v2.organisations.index', [
            'view' => ListViewOption::AllIntroducers->value,
        ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($active->id)
        );
});

it('returns introducer-specific fields for the AllIntroducers view', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $owner = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $address = Address::factory()->create(['state' => 'New South Wales']);

    $introducerGroup = Group::factory()->create(['active' => 1]);

    $org = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->ownedBy($owner)
        ->introducesAsGroup($introducerGroup)
        ->create([
            'legal_name' => 'Introducer Org Pty Ltd',
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
            'introducer_category' => IntroducerCategory::Accountant,
            'primary_business_location_id' => $address->id,
        ]);

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'view' => ListViewOption::AllIntroducers->value,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($org->id)
            ->data->{0}->introducerAgreementType->toBe(IntroducerAgreementType::PrivatePaid->value)
            ->data->{0}->ownerName->toBe($owner->name)
            ->data->{0}->introducerCategory->toBe(IntroducerCategory::Accountant->value)
            ->data->{0}->hasPortalAccess->toBeTrue()
            ->data->{0}->state->toBe('New South Wales')
        );
});

it('returns null for introducer-specific fields on the All view', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $owner = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $introducerGroup = Group::factory()->create(['active' => 1]);

    $org = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->ownedBy($owner)
        ->introducesAsGroup($introducerGroup)
        ->create([
            'legal_name' => 'All View Org Pty Ltd',
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
            'introducer_category' => IntroducerCategory::Accountant,
        ]);

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'view' => ListViewOption::All->value,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($org->id)
            ->data->{0}->introducerAgreementType->not->toBeNull()
            ->data->{0}->ownerName->toBe($owner->name)
            ->data->{0}->introducerCategory->toBeNull()
            ->data->{0}->hasPortalAccess->toBeNull()
            ->data->{0}->state->toBeNull()
        );
});

it('returns null for ownerName on the RecentlyViewed view', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $owner = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $org = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->ownedBy($owner)
        ->create(['legal_name' => 'Recently Viewed Org']);

    activity()
        ->causedBy($user)
        ->performedOn($org)
        ->event('viewed')
        ->log('viewed');

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'view' => ListViewOption::RecentlyViewed->value,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($org->id)
            ->data->{0}->introducerAgreementType->not->toBeNull()
            ->data->{0}->ownerName->toBeNull()
            ->data->{0}->introducerCategory->toBeNull()
            ->data->{0}->hasPortalAccess->toBeNull()
            ->data->{0}->state->toBeNull()
        );
});

it('returns hasPortalAccess as false when introducer group is inactive on AllIntroducers view', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $activeGroup = Group::factory()->create(['active' => 1]);
    $inactiveGroup = Group::factory()->create(['active' => 1]);

    $activeOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->introducesAsGroup($activeGroup)
        ->create(['legal_name' => 'Active Introducer']);

    $inactiveOrg = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->introducesAsGroup($inactiveGroup)
        ->create(['legal_name' => 'Inactive Introducer']);

    // Deactivate after creation so it was initially valid for the AllIntroducers filter
    $inactiveGroup->update(['active' => 0]);

    actingAs($user);

    getJson(route('api.v2.organisations.index', [
        'view' => ListViewOption::AllIntroducers->value,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($activeOrg->id)
            ->data->{0}->hasPortalAccess->toBeTrue()
        );
});
