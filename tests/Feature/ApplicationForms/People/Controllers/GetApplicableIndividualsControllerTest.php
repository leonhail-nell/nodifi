<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\User;
use App\Values\AustralianPhoneNumber;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

it('rejects non-nodifi users', function () {
    $user = User::factory()->introducer()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);

    $person = Person::factory()->create();
    $application->people()->save($person);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.people.applicable-individuals', [
                'application' => $application->guid,
                'person' => $person->id,
            ]),
        )
        ->assertForbidden();
});

it('rejects users without NewCRM access', function () {
    $user = User::factory()->nodifi()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);

    $person = Person::factory()->create();
    $application->people()->save($person);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.people.applicable-individuals', [
                'application' => $application->guid,
                'person' => $person->id,
            ]),
        )
        ->assertForbidden();
});

it('can get applicable individuals for application group', function () {
    $user = User::factory()->newcrm()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $person = Person::factory()->create();
    $application->people()->save($person);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'middle_name' => null,
            'last_name' => 'Smith',
            'email' => 'jane.smith@email.test',
            'phone' => AustralianPhoneNumber::make('0400000000'),
        ]);

    Individual::factory()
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
            uri: route('api.v2.applications.forms.people.applicable-individuals', [
                'application' => $application->guid,
                'person' => $person->id,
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

it('filters individuals by first name', function () {
    $user = User::factory()->newcrm()->create();

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $person = Person::factory()->create();
    $application->people()->save($person);

    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.people.applicable-individuals', [
                'application' => $application->guid,
                'person' => $person->id,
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

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $person = Person::factory()->create();
    $application->people()->save($person);

    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.people.applicable-individuals', [
                'application' => $application->guid,
                'person' => $person->id,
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

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $person = Person::factory()->create();
    $application->people()->save($person);

    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'phone' => AustralianPhoneNumber::make('0400000000'),
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone' => AustralianPhoneNumber::make('0411111111'),
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.people.applicable-individuals', [
                'application' => $application->guid,
                'person' => $person->id,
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

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $person = Person::factory()->create();
    $application->people()->save($person);

    $matchingIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane.smith@email.test',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@email.test',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.people.applicable-individuals', [
                'application' => $application->guid,
                'person' => $person->id,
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

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $person = Person::factory()->create();
    $application->people()->save($person);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'a',
            'middle_name' => 'a',
            'last_name' => 'a',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'a',
            'middle_name' => 'a',
            'last_name' => 'b',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'a',
            'middle_name' => 'b',
            'last_name' => 'a',
        ]);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'b',
            'middle_name' => 'a',
            'last_name' => 'a',
        ]);

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.people.applicable-individuals', [
                'application' => $application->guid,
                'person' => $person->id,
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

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $person = Person::factory()->create();
    $application->people()->save($person);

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
            uri: route('api.v2.applications.forms.people.applicable-individuals', [
                'application' => $application->guid,
                'person' => $person->id,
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

    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $user->id,
    ]);
    $group = $application->group;

    $person = Person::factory()->create();
    $application->people()->save($person);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->count(20)
        ->create();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.people.applicable-individuals', [
                'application' => $application->guid,
                'person' => $person->id,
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

    $person = Person::factory()->create();
    $application->people()->save($person);

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->count(10)
        ->create();

    actingAs($user)
        ->getJson(
            uri: route('api.v2.applications.forms.people.applicable-individuals', [
                'application' => $application->guid,
                'person' => $person->id,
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
