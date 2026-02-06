<?php

declare(strict_types=1);

use App\Events\NodifiCrm\ContactCreated;
use App\Events\NodifiCrm\ContactUpdated;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Salesforce\Data\ContactData;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles ContactCreated event and syncs Individual', function () {
    $brokerGroup = Group::factory()
        ->nodifiCrm()
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_NEW',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: 1,
        mycrmId: 456,
        email: 'new@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'New',
        middleName: null,
        lastName: 'Contact',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    // Dispatch the event
    ContactCreated::dispatch($contact);

    // Verify Individual was created
    $individual = Individual::where('external_id', 'SF_CONTACT_NEW')->first();

    expect($individual)
        ->not->toBeNull()
        ->first_name->toBe('New')
        ->last_name->toBe('Contact')
        ->email->toBe('new@example.test');
});

it('handles ContactUpdated event and syncs Individual', function () {
    $brokerGroup = Group::factory()
        ->nodifiCrm()
        ->create();

    // Create existing individual
    $existing = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->withExternalId('SF_CONTACT_EXISTING')
        ->create([
            'first_name' => 'Old',
            'last_name' => 'Name',
            'email' => 'old@example.test',
        ]);

    $contact = new ContactData(
        id: 'SF_CONTACT_EXISTING',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: 1,
        mycrmId: 456,
        email: 'updated@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'Updated',
        middleName: null,
        lastName: 'Name',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    // Dispatch the event
    ContactUpdated::dispatch($contact);

    // Verify Individual was updated
    $individual = Individual::where('external_id', 'SF_CONTACT_EXISTING')->first();

    expect($individual)
        ->not->toBeNull()
        ->id->toBe($existing->id) // Same individual
        ->first_name->toBe('Updated') // Updated
        ->email->toBe('updated@example.test'); // Updated
});

it('calls SyncIndividualFromNodifiCrmContact action for ContactCreated', function () {
    $brokerGroup = Group::factory()
        ->nodifiCrm()
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_ACTION_TEST',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: 1,
        mycrmId: 456,
        email: 'action@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'Action',
        middleName: null,
        lastName: 'Test',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    // Dispatch the event
    ContactCreated::dispatch($contact);

    // Verify Individual was created by the action
    $individual = Individual::where('external_id', 'SF_CONTACT_ACTION_TEST')->first();

    expect($individual)
        ->not->toBeNull()
        ->first_name->toBe('Action')
        ->last_name->toBe('Test')
        ->email->toBe('action@example.test');
});

it('calls SyncIndividualFromNodifiCrmContact action for ContactUpdated', function () {
    $brokerGroup = Group::factory()
        ->nodifiCrm()
        ->create();

    // Create existing individual
    Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->withExternalId('SF_CONTACT_UPDATE_ACTION')
        ->create([
            'first_name' => 'Old',
            'last_name' => 'Name',
        ]);

    $contact = new ContactData(
        id: 'SF_CONTACT_UPDATE_ACTION',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: 1,
        mycrmId: 456,
        email: 'update@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'Update',
        middleName: null,
        lastName: 'Test',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    // Dispatch the event
    ContactUpdated::dispatch($contact);

    // Verify Individual was updated by the action
    $individual = Individual::where('external_id', 'SF_CONTACT_UPDATE_ACTION')->first();

    expect($individual)
        ->not->toBeNull()
        ->first_name->toBe('Update') // Updated
        ->last_name->toBe('Test') // Updated
        ->email->toBe('update@example.test');
});
