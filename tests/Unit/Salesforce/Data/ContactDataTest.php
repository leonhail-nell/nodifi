<?php

declare(strict_types=1);

use App\Salesforce\Data\ContactData;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

describe(ContactData::class, function () {
    it('generates a display name from name parts', function (
        ?string $firstName,
        ?string $middleName,
        ?string $lastName,
        string $expectedDisplayName,
    ) {
        $contact = new ContactData(
            id: 'test-id',
            brokerGroupId: null,
            brokerGroupName: null,
            ownerId: null,
            mycrmId: null,
            email: null,
            phone: null,
            mobilePhone: null,
            firstName: $firstName,
            middleName: $middleName,
            lastName: $lastName,
            birthdate: null,
            title: null,
            campaigns: [],
        );

        expect($contact->displayName())->toBe($expectedDisplayName);
    })->with([
        'full name' => ['John', 'William', 'Doe', 'John William Doe'],
        'first and last only' => ['John', null, 'Doe', 'John Doe'],
        'first only' => ['John', null, null, 'John'],
        'last only' => [null, null, 'Doe', 'Doe'],
        'middle and last' => [null, 'William', 'Doe', 'William Doe'],
        'all null' => [null, null, null, ''],
    ]);

    it('can be instantiated with new sole trader fields', function () {
        $contact = new ContactData(
            id: 'test-id',
            brokerGroupId: 123,
            brokerGroupName: 'Test Broker',
            ownerId: 456,
            mycrmId: 789,
            email: 'test@example.com',
            phone: '0212345678',
            mobilePhone: '0412345678',
            firstName: 'John',
            middleName: null,
            lastName: 'Smith',
            birthdate: Date::parse('1990-01-15'),
            title: 'Mr',
            campaigns: [],
            optedOutOfEmail: false,
            isSoleTrader: true,
            businessName: 'Smith Enterprises',
            abnRegistrationDate: Date::parse('2015-06-01'),
            gstRegistrationDate: Date::parse('2015-07-01'),
            preferredName: 'Johnny',
            website: 'https://smithenterprises.com.au',
        );

        expect($contact)
            ->toBeInstanceOf(ContactData::class)
            ->isSoleTrader->toBeTrue()
            ->businessName->toBe('Smith Enterprises')
            ->abnRegistrationDate->toDateString()->toBe('2015-06-01')
            ->gstRegistrationDate->toDateString()->toBe('2015-07-01')
            ->preferredName->toBe('Johnny')
            ->website->toBe('https://smithenterprises.com.au');
    });

    it('defaults new fields to appropriate values when not provided', function () {
        $contact = new ContactData(
            id: 'test-id',
            brokerGroupId: null,
            brokerGroupName: null,
            ownerId: null,
            mycrmId: null,
            email: null,
            phone: null,
            mobilePhone: null,
            firstName: 'John',
            middleName: null,
            lastName: 'Smith',
            birthdate: null,
            title: null,
            campaigns: [],
        );

        expect($contact)
            ->isSoleTrader->toBeFalse()
            ->businessName->toBeNull()
            ->abnRegistrationDate->toBeNull()
            ->gstRegistrationDate->toBeNull()
            ->preferredName->toBeNull()
            ->website->toBeNull();
    });
});
