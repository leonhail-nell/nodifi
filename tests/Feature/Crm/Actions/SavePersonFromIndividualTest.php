<?php

declare(strict_types=1);

use App\Crm\Actions\SavePersonFromIndividual;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can create a new person from an individual', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'David',
            'last_name' => 'Smith',
            'email' => 'john.smith@example.test',
            'phone' => AustralianPhoneNumber::make('0412345678'),
            'date_of_birth' => Date::parse('1990-05-15'),
        ]);

    $person = app(SavePersonFromIndividual::class)->__invoke(
        individual: $individual,
        application: $application,
    );

    expect($person)
        ->application_id->toBe($application->id)
        ->individual_id->toBe($individual->id)
        ->kind_id->toBe(Kinds\Person::individual()->value)
        ->first_name->toBe('John')
        ->middle_name->toBe('David')
        ->last_name->toBe('Smith')
        ->email->toBe('john.smith@example.test')
        ->mobile_phone->toBe('0412345678')
        ->date_of_birth->toEqual(Date::parse('1990-05-15'));
});

it('can update an existing person from an individual', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Jane',
            'middle_name' => 'Marie',
            'last_name' => 'Doe',
            'email' => 'jane.doe@example.test',
            'phone' => AustralianPhoneNumber::make('0498765432'),
            'date_of_birth' => Date::parse('1985-10-20'),
        ]);

    $existingPerson = Person::factory()
        ->for($application)
        ->create([
            'first_name' => 'Old',
            'last_name' => 'Name',
        ]);

    $person = app(SavePersonFromIndividual::class)->__invoke(
        individual: $individual,
        application: $application,
        person: $existingPerson,
    );

    expect($person)
        ->id->toBe($existingPerson->id)
        ->first_name->toBe('Jane')
        ->middle_name->toBe('Marie')
        ->last_name->toBe('Doe')
        ->email->toBe('jane.doe@example.test')
        ->mobile_phone->toBe('0498765432');
});

it('can handle individual with sole trader information', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->asSoleTrader()
        ->create([
            'first_name' => 'Sarah',
            'last_name' => 'Wilson',
            'abn' => '12345678901',
            'abn_registration_date' => Date::parse('2015-03-01'),
            'gst_registration_date' => Date::parse('2015-06-01'),
        ]);

    $person = app(SavePersonFromIndividual::class)->__invoke(
        individual: $individual,
        application: $application,
    );

    expect($person)
        ->abn->toBe('12345678901')
        ->abn_registration_date->toEqual(Date::parse('2015-03-01'))
        ->gst_registration_date->toEqual(Date::parse('2015-06-01'));
});

it('can handle individual without phone number', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Michael',
            'last_name' => 'Brown',
            'phone' => null,
        ]);

    $person = app(SavePersonFromIndividual::class)->__invoke(
        individual: $individual,
        application: $application,
    );

    expect($person)
        ->mobile_phone->toBeNull();
});

it('can create occupancy with residential address', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $residentialAddress = Address::factory()->create([
        'street_number' => '42',
        'street_name' => 'Main',
        'street_type' => 'Street',
        'suburb' => 'Adelaide',
        'state' => 'South Australia',
        'postcode' => '5000',
        'country' => 'Australia',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->for($residentialAddress, 'residentialAddress')
        ->create([
            'first_name' => 'Emma',
            'last_name' => 'Taylor',
        ]);

    $person = app(SavePersonFromIndividual::class)->__invoke(
        individual: $individual,
        application: $application,
    );

    expect($person->occupancies)->toHaveCount(1);

    $occupancy = $person->occupancies->first();
    $address = $occupancy->address;

    expect($occupancy)
        ->not->toBeNull()
        ->and($address)
        ->not->toBeNull()
        ->application_id->toBe($application->id)
        ->street_number->toBe('42')
        ->street_name->toBe('Main')
        ->street_type->toBe('Street')
        ->suburb->toBe('Adelaide')
        ->state->toBe('South Australia')
        ->postcode->toBe('5000')
        ->country->toBe('Australia');
});

it('can create new occupancy if existing address does not match', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $residentialAddress = Address::factory()->create([
        'street_number' => '99',
        'street_name' => 'Different',
        'street_type' => 'Road',
        'suburb' => 'Sydney',
        'state' => 'New South Wales',
        'postcode' => '2000',
        'country' => 'Australia',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->for($residentialAddress, 'residentialAddress')
        ->create([
            'first_name' => 'Sophia',
            'last_name' => 'Martinez',
        ]);

    $person = Person::factory()
        ->for($application)
        ->create();

    $existingAddress = Address::factory()->create([
        'application_id' => $application->id,
        'street_number' => '1',
        'street_name' => 'Old',
        'street_type' => 'Street',
        'suburb' => 'Brisbane',
        'state' => 'Queensland',
        'postcode' => '4000',
        'country' => 'Australia',
    ]);

    $person->occupancies()->create([
        'address_id' => $existingAddress->id,
        'occupancy_situation' => Values\OccupancySituation::current()->value,
    ]);

    $person->refresh();
    $originalOccupancyCount = $person->occupancies()->count();

    $updatedPerson = app(SavePersonFromIndividual::class)->__invoke(
        individual: $individual,
        application: $application,
        person: $person,
    );

    expect($updatedPerson->occupancies()->count())->toBe($originalOccupancyCount + 1);
});

it('can handle individual without residential address', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Liam',
            'last_name' => 'Anderson',
            'residential_address_id' => null,
        ]);

    $person = app(SavePersonFromIndividual::class)->__invoke(
        individual: $individual,
        application: $application,
    );

    expect($person)
        ->first_name->toBe('Liam')
        ->last_name->toBe('Anderson')
        ->and($person->occupancies)->toHaveCount(0);
});

it('can handle nullable fields', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Isabella',
            'middle_name' => null,
            'last_name' => 'Garcia',
            'email' => null,
            'phone' => null,
            'date_of_birth' => null,
            'abn' => null,
            'abn_registration_date' => null,
            'gst_registration_date' => null,
        ]);

    $person = app(SavePersonFromIndividual::class)->__invoke(
        individual: $individual,
        application: $application,
    );

    expect($person)
        ->first_name->toBe('Isabella')
        ->middle_name->toBeNull()
        ->last_name->toBe('Garcia')
        ->email->toBeNull()
        ->mobile_phone->toBeNull()
        ->date_of_birth->toBeNull()
        ->abn->toBeNull()
        ->abn_registration_date->toBeNull()
        ->gst_registration_date->toBeNull();
});

it('sets the person kind to individual', function () {
    $brokerGroup = Group::factory()->newcrm()->create();
    $application = Application::factory()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $person = app(SavePersonFromIndividual::class)->__invoke(
        individual: $individual,
        application: $application,
    );

    expect($person->kind_id)->toBe(Kinds\Person::individual()->value);
});
