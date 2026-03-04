<?php

declare(strict_types=1);

use App\MyCRM\Data\Contacts\People\CreatePersonData;
use App\Salesforce\Data\ContactData;
use Illuminate\Support\Facades\Date;

uses()->group(
    'MyCRM',
    'Salesforce',
    'SalesforceContactSync'
);

describe(CreatePersonData::class, function () {
    it('can create a contact object with an adviser id', function () {
        $person = new CreatePersonData(
            email: 'test.person@nodifi.test',
            allocatedAdviserId: 0,
            gender: null,
            mobilePhone: '0412345678',
            firstName: 'Test',
            middleName: '',
            lastName: 'Person',
            dateOfBirth: null,
            title: 'Director',
            addresses: [],
        );

        expect($person->withAdviserId(123456))
            ->email->toBe('test.person@nodifi.test')
            ->allocatedAdviserId->toBe(123456)
            ->gender->toBeNull()
            ->mobilePhone->toBe('0412345678')
            ->firstName->toBe('Test')
            ->middleName->toBe('')
            ->lastName->toBe('Person')
            ->dateOfBirth->toBeNull()
            ->title->toBe('Director')
            ->addresses->toBeEmpty();
    });

    it('uses the fallback mobile phone when mobilePhone is empty', function () {
        $person = new CreatePersonData(
            email: 'test.person@nodifi.test',
            allocatedAdviserId: 0,
            gender: null,
            mobilePhone: '',
            firstName: 'Test',
            middleName: '',
            lastName: 'Person',
            dateOfBirth: null,
            addresses: [],
        );

        expect($person->mobilePhone)->toBe(CreatePersonData::FALLBACK_MOBILE_PHONE);
    });

    it('uses the fallback mobile phone when mobilePhone is blank whitespace', function () {
        $person = new CreatePersonData(
            email: 'test.person@nodifi.test',
            allocatedAdviserId: 0,
            gender: null,
            mobilePhone: '   ',
            firstName: 'Test',
            middleName: '',
            lastName: 'Person',
            dateOfBirth: null,
            addresses: [],
        );

        expect($person->mobilePhone)->toBe(CreatePersonData::FALLBACK_MOBILE_PHONE);
    });

    it('preserves the provided mobile phone when mobilePhone is filled', function () {
        $person = new CreatePersonData(
            email: 'test.person@nodifi.test',
            allocatedAdviserId: 0,
            gender: null,
            mobilePhone: '0498765432',
            firstName: 'Test',
            middleName: '',
            lastName: 'Person',
            dateOfBirth: null,
            addresses: [],
        );

        expect($person->mobilePhone)->toBe('0498765432');
    });

    it('maps a salesforce contact onto a mycrm person', function () {
        $contact = new ContactData(
            id: '0039200000lVvn4AAC',
            brokerGroupId: null,
            brokerGroupName: null,
            ownerId: null,
            mycrmId: null,
            email: 'salesforce.contact@salesforce.test',
            phone: null,
            mobilePhone: '0498765432',
            firstName: 'Salesforce',
            middleName: 'Contact',
            lastName: 'Person',
            birthdate: Date::parse('1990-01-02'),
            title: 'Director',
            campaigns: [],
            optedOutOfEmail: false,
        );

        expect(CreatePersonData::fromNodifiCrm($contact))
            ->email->toBe('salesforce.contact@salesforce.test')
            ->allocatedAdviserId->toBe(0)
            ->gender->toBeNull()
            ->phone->toBeNull()
            ->mobilePhone->toBe('0498765432')
            ->firstName->toBe('Salesforce')
            ->middleName->toBe('Contact')
            ->lastName->toBe('Person')
            ->dateOfBirth->toDateString()->toBe('1990-01-02')
            ->title->toBe('Director')
            ->addresses->toBeEmpty()
            ->consentMarketing->toBeTrue();
    });
});
