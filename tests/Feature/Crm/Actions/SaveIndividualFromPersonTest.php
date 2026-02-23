<?php

declare(strict_types=1);

use App\Crm\Actions\SaveIndividualFromPerson;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can create a new individual from a person', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $person = Person::factory()
        ->for($application)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'David',
            'last_name' => 'Smith',
            'email' => 'john.smith@example.test',
            'mobile_phone' => '0412345678',
            'date_of_birth' => Date::parse('1990-05-15'),
        ]);

    $individual = app(SaveIndividualFromPerson::class)->__invoke(
        person: $person,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($individual)
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->first_name->toBe('John')
        ->middle_name->toBe('David')
        ->last_name->toBe('Smith')
        ->email->toBe('john.smith@example.test')
        ->date_of_birth->toEqual(Date::parse('1990-05-15'))
        ->and($individual->phone->value())->toBe('0412345678');
});

it('throws when duplicates exist and not acknowledged', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    $person = Person::factory()
        ->for($application)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'mobile_phone' => null,
        ]);

    app(SaveIndividualFromPerson::class)->__invoke(
        person: $person,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: false,
    );
})->throws(UnacknowledgedDuplicateIndividualException::class);

it('allows creation when duplicates are acknowledged', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    $person = Person::factory()
        ->for($application)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'mobile_phone' => null,
        ]);

    $individual = app(SaveIndividualFromPerson::class)->__invoke(
        person: $person,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($individual)
        ->first_name->toBe('John')
        ->last_name->toBe('Smith');
});

it('creates residential address from current occupancy', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $person = Person::factory()
        ->for($application)
        ->create([
            'first_name' => 'Emma',
            'last_name' => 'Taylor',
            'mobile_phone' => null,
        ]);

    $address = Address::factory()->create([
        'application_id' => $application->id,
        'street_number' => '42',
        'street_name' => 'Main',
        'street_type' => 'Street',
        'suburb' => 'Adelaide',
        'state' => 'South Australia',
        'postcode' => '5000',
        'country' => 'Australia',
    ]);

    Occupancy::factory()->current()->create([
        'person_id' => $person->id,
        'address_id' => $address->id,
    ]);

    $individual = app(SaveIndividualFromPerson::class)->__invoke(
        person: Person::find($person->id),
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($individual->residentialAddress)
        ->not->toBeNull()
        ->street_number->toBe('42')
        ->street_name->toBe('Main')
        ->street_type->toBe('Street')
        ->suburb->toBe('Adelaide')
        ->state->toBe('South Australia')
        ->postcode->toBe('5000')
        ->country->toBe('Australia');
});

it('handles person without current address', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $person = Person::factory()
        ->for($application)
        ->create([
            'first_name' => 'Liam',
            'last_name' => 'Anderson',
            'mobile_phone' => null,
        ]);

    $individual = app(SaveIndividualFromPerson::class)->__invoke(
        person: $person,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($individual)
        ->first_name->toBe('Liam')
        ->last_name->toBe('Anderson')
        ->residential_address_id->toBeNull();
});

it('handles person without phone number', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $person = Person::factory()
        ->for($application)
        ->create([
            'first_name' => 'Michael',
            'last_name' => 'Brown',
            'mobile_phone' => null,
        ]);

    $individual = app(SaveIndividualFromPerson::class)->__invoke(
        person: $person,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($individual)
        ->phone->toBeNull();
});

it('handles nullable fields', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $person = Person::factory()
        ->for($application)
        ->create([
            'first_name' => 'Isabella',
            'middle_name' => null,
            'last_name' => 'Garcia',
            'email' => null,
            'mobile_phone' => null,
            'date_of_birth' => null,
            'abn' => null,
            'abn_registration_date' => null,
            'gst_registration_date' => null,
        ]);

    $individual = app(SaveIndividualFromPerson::class)->__invoke(
        person: $person,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($individual)
        ->first_name->toBe('Isabella')
        ->middle_name->toBeNull()
        ->last_name->toBe('Garcia')
        ->email->toBeNull()
        ->phone->toBeNull()
        ->date_of_birth->toBeNull()
        ->abn->toBeNull()
        ->abn_registration_date->toBeNull()
        ->gst_registration_date->toBeNull();
});

it('links person back to individual', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $person = Person::factory()
        ->for($application)
        ->create([
            'first_name' => 'Sarah',
            'last_name' => 'Wilson',
            'individual_id' => null,
            'mobile_phone' => null,
        ]);

    $individual = app(SaveIndividualFromPerson::class)->__invoke(
        person: $person,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($person->refresh())
        ->individual_id->toBe($individual->id);
});

it('maps sole trader information', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $person = Person::factory()
        ->for($application)
        ->create([
            'first_name' => 'Sarah',
            'last_name' => 'Wilson',
            'mobile_phone' => null,
            'is_sole_trader' => true,
            'abn' => '12345678901',
            'abn_registration_date' => Date::parse('2015-03-01'),
            'gst_registration_date' => Date::parse('2015-06-01'),
        ]);

    $individual = app(SaveIndividualFromPerson::class)->__invoke(
        person: $person,
        owner: $this->resolveActor('user'),
        ownerGroup: $brokerGroup,
        duplicateChecked: true,
    );

    expect($individual)
        ->is_sole_trader->toBeTrue()
        ->abn->toBe('12345678901')
        ->abn_registration_date->toEqual(Date::parse('2015-03-01'))
        ->gst_registration_date->toEqual(Date::parse('2015-06-01'));
});
