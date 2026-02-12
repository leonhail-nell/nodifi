<?php

declare(strict_types=1);

use App\Crm\Individuals\Actions\AssociatePersonWithIndividual;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('associates an existing individual with a person', function () {
    $group = Group::factory()->newcrm()->create();

    $user = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    $person = Person::factory()->create([
        'first_name' => 'Test',
        'last_name' => 'Person',
    ]);
    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    expect(app(AssociatePersonWithIndividual::class)->__invoke(
        owner: $user,
        ownerGroup: $group,
        person: $person,
        individual: $individual,
    ))->individual_id->toBe($individual->id);
});

it('creates a new individual when none is provided', function () {
    $group = Group::factory()->newcrm()->create();

    $user = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    $person = Person::factory()->create([
        'first_name' => 'Test',
        'middle_name' => 'Middle',
        'last_name' => 'Person',
        'email' => 'test@example.com',
        'mobile_phone' => '0411111111',
    ]);

    expect(app(AssociatePersonWithIndividual::class)->__invoke(
        owner: $user,
        ownerGroup: $group,
        person: $person,
    ))->individual_id->not->toBeNull();

    expect(Individual::find($person->refresh()->individual_id))
        ->first_name->toBe('Test')
        ->middle_name->toBe('Middle')
        ->last_name->toBe('Person')
        ->email->toBe('test@example.com')
        ->owning_user_id->toBe($user->id)
        ->owning_broker_group_id->toBe($group->id);
});

it('creates an individual with empty names when person has null values', function () {
    $group = Group::factory()->newcrm()->create();

    $user = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    $person = Person::factory()->create([
        'first_name' => null,
        'last_name' => null,
        'mobile_phone' => null,
        'email' => null,
    ]);

    expect(app(AssociatePersonWithIndividual::class)->__invoke(
        owner: $user,
        ownerGroup: $group,
        person: $person,
    ))->individual_id->not->toBeNull();

    expect(Individual::find($person->refresh()->individual_id))
        ->first_name->toBe('')
        ->last_name->toBe('');
});

it('throws an exception when a duplicate individual exists', function () {
    $group = Group::factory()->newcrm()->create();

    $user = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Test',
            'last_name' => 'Person',
        ]);

    $person = Person::factory()->create([
        'first_name' => 'Test',
        'last_name' => 'Person',
        'mobile_phone' => '0411111111',
    ]);

    app(AssociatePersonWithIndividual::class)->__invoke(
        owner: $user,
        ownerGroup: $group,
        person: $person,
    );
})->throws(UnacknowledgedDuplicateIndividualException::class);

it('skips duplicate check when duplicateChecked flag is true', function () {
    $group = Group::factory()->newcrm()->create();

    $user = User::factory()
        ->active()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->create();

    Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'first_name' => 'Test',
            'last_name' => 'Person',
        ]);

    $person = Person::factory()->create([
        'first_name' => 'Test',
        'last_name' => 'Person',
        'mobile_phone' => '0411111111',
    ]);

    $result = app(AssociatePersonWithIndividual::class)->__invoke(
        owner: $user,
        ownerGroup: $group,
        person: $person,
        duplicateChecked: true,
    );

    expect($result)
        ->individual_id->not->toBeNull();

    expect(Individual::where('owning_broker_group_id', $group->id)->count())->toBe(2);
});
