<?php

declare(strict_types=1);

use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\User;
use App\Values\AustralianPhoneNumber;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('returns individuals in the correct structure', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => new AustralianPhoneNumber('0400000000'),
        ]);

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'first_name' => 'Jane',
            'middle_name' => null,
            'last_name' => 'Smith',
            'email' => 'jane.smith@example.com',
            'phone' => new AustralianPhoneNumber('0400000000'),
        ]);

    actingAs($user)
        ->getJson(route('api.v2.organisations.home.applicable-key-contacts', $organisation))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->not->toBeNull()
            ->meta->not->toBeNull()
            ->links->not->toBeNull()
            ->data->toHaveCount(2)
            ->data->{0}->id->toBe($individual2->id)
            ->data->{0}->title->toBe('Jane Smith')
            ->data->{0}->subtitles->toContain('0400 000 000', 'jane.smith@example.com')
            ->data->{1}->id->toBe($individual1->id)
            ->data->{1}->title->toBe('John Doe')
            ->data->{1}->subtitles->toContain('0400 000 000', 'john.doe@example.com')
        );
});

it('returns individuals that belong to the authenticated user\'s group only', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $otherUser = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    // Individual belonging to current user's group
    $userIndividual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'first_name' => 'User',
            'middle_name' => null,
            'last_name' => 'Individual',
        ]);

    // Individual belonging to different user's group
    Individual::factory()
        ->ownedByBrokerGroup($otherUser->defaultGroup)
        ->create([
            'first_name' => 'Other',
            'middle_name' => null,
            'last_name' => 'Individual',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.organisations.home.applicable-key-contacts', $organisation))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($userIndividual->id)
            ->data->{0}->title->toBe('User Individual')
        );
});

it('filters individuals when filter parameter is provided', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => null,
            'last_name' => 'Doe',
        ]);

    $filteredIndividual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'first_name' => 'Jane',
            'middle_name' => null,
            'last_name' => 'Smith',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.organisations.home.applicable-key-contacts', [$organisation, 'filter' => 'Jane']))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($filteredIndividual->id)
            ->data->{0}->title->toBe('Jane Smith')
        );
});

it('returns paginated results', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    Individual::factory()
        ->count(25)
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    actingAs($user)
        ->getJson(route('api.v2.organisations.home.applicable-key-contacts', [$organisation, 'per_page' => 10]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(10)
            ->meta->current_page->toBe(1)
            ->meta->total->toBe(25)
        );
});

it('excludes individuals who are already key contacts for the organisation', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create();

    $keyContactIndividual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'first_name' => 'Key',
            'middle_name' => null,
            'last_name' => 'Contact',
        ]);

    $availableIndividual = Individual::factory()
        ->ownedByBrokerGroup($user->defaultGroup)
        ->create([
            'first_name' => 'Available',
            'middle_name' => null,
            'last_name' => 'Individual',
        ]);

    AddCrmPart::make($user->defaultGroup)
        ->add($keyContactIndividual)
        ->to($organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    actingAs($user)
        ->getJson(route('api.v2.organisations.home.applicable-key-contacts', $organisation))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->toHaveCount(1)
            ->data->{0}->id->toBe($availableIndividual->id)
            ->data->{0}->title->toBe('Available Individual')
        );
});

it('sorts individuals by full name', function () {
    $user = User::factory()->newcrm()->create();
    $group = $user->defaultGroup;

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $firstIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'a',
            'middle_name' => 'a',
            'last_name' => 'a',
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

    $secondIndividual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'a',
            'middle_name' => 'a',
            'last_name' => 'b',
        ]);

    actingAs($user)
        ->getJson(route('api.v2.organisations.home.applicable-key-contacts', [$organisation]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->data->{0}->title->toBe('a a a')
            ->data->{1}->title->toBe('a a b')
            ->data->{2}->title->toBe('a b a')
            ->data->{3}->title->toBe('b a a')
        );
});
