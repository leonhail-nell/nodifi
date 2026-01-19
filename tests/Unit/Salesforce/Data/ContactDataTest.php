<?php

declare(strict_types=1);

use App\Salesforce\Data\ContactData;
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
});
