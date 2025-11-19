<?php

declare(strict_types=1);

use App\Crm\Individuals\Actions\CheckForDuplicates;

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Values\AustralianPhoneNumber;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can locate duplicate individuals by first name and last name combination', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
        ]);

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);

    $individual3 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'middle_name' => 'King',
            'last_name' => 'Smith',
            'preferred_name' => 'Jonny',
        ]);

    expect(app(CheckForDuplicates::class)->__invoke(
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
    ))
        ->pluck('id')
        ->toArray()
        ->toEqualCanonicalizing([$individual1->id, $individual3->id]);
});

it('can locate duplicate individuals by phone number', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'phone' => AustralianPhoneNumber::make('0445 786 315'),
        ]);

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'phone' => AustralianPhoneNumber::make('1300 123 456'),
        ]);

    $individual3 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'phone' => AustralianPhoneNumber::make('+614 4578 6315'),
        ]);

    expect(app(CheckForDuplicates::class)->__invoke(
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'Does Not',
        lastName: 'Matter',
        phone: '0445786315'
    ))
        ->pluck('id')
        ->toArray()
        ->toEqualCanonicalizing([$individual1->id, $individual3->id]);
});

it('can locate duplicate individuals by email', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'email' => 'individual1@example.test',
        ]);

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'email' => 'individual2@example.test',
        ]);

    $individual3 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'email' => 'individual1@example.test',
        ]);

    expect(app(CheckForDuplicates::class)->__invoke(
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'Does Not',
        lastName: 'Matter',
        email: 'individual1@example.test'
    ))
        ->pluck('id')
        ->toArray()
        ->toEqualCanonicalizing([$individual1->id, $individual3->id]);
});

it('can locate duplicate individuals by multiple aspects', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'phone' => AustralianPhoneNumber::make('0445 786 315'),
        ]);

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'phone' => AustralianPhoneNumber::make('1300 123 456'),
        ]);

    $individual3 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Someone',
            'last_name' => 'Else',
            'phone' => AustralianPhoneNumber::make('+614 4578 6315'),
        ]);

    expect(app(CheckForDuplicates::class)->__invoke(
        ownedByBrokerGroup: $brokerGroup,
        firstName: 'John',
        lastName: 'Smith',
        phone: '0445786315'
    ))
        ->pluck('id')
        ->toArray()
        ->toEqualCanonicalizing([$individual1->id, $individual2->id, $individual3->id]);
});
