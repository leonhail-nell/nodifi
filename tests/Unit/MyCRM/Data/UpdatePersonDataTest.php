<?php

declare(strict_types=1);

use App\MyCRM\Data\Contacts\People\UpdatePersonData;
use App\Salesforce\Data\ContactData;
use Illuminate\Support\Facades\Date;

uses()->group(
    'MyCRM',
    'Salesforce',
    'SalesforceContactSync'
);

describe(UpdatePersonData::class, function () {
    it('uses the fallback mobile phone when mobilePhone is empty', function () {
        $person = new UpdatePersonData(
            email: 'test.person@nodifi.test',
            mobilePhone: '',
            firstName: 'Test',
            middleName: '',
            lastName: 'Person',
            dateOfBirth: null,
        );

        expect($person->mobilePhone)->toBe(UpdatePersonData::FALLBACK_MOBILE_PHONE);
    });

    it('uses the fallback mobile phone when mobilePhone is blank whitespace', function () {
        $person = new UpdatePersonData(
            email: 'test.person@nodifi.test',
            mobilePhone: '   ',
            firstName: 'Test',
            middleName: '',
            lastName: 'Person',
            dateOfBirth: null,
        );

        expect($person->mobilePhone)->toBe(UpdatePersonData::FALLBACK_MOBILE_PHONE);
    });

    it('preserves the provided mobile phone when mobilePhone is filled', function () {
        $person = new UpdatePersonData(
            email: 'test.person@nodifi.test',
            mobilePhone: '0498765432',
            firstName: 'Test',
            middleName: '',
            lastName: 'Person',
            dateOfBirth: null,
        );

        expect($person->mobilePhone)->toBe('0498765432');
    });

    it('maps a salesforce person onto a mycrm entity', function () {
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

        expect(UpdatePersonData::fromNodifiCrm($contact))
            ->email->toBe('salesforce.contact@salesforce.test')
            ->phone->toBeNull()
            ->mobilePhone->toBe('0498765432')
            ->firstName->toBe('Salesforce')
            ->middleName->toBe('Contact')
            ->lastName->toBe('Person')
            ->dateOfBirth->toDateString()->toBe('1990-01-02')
            ->title->toBe('Director')
            ->gender->toBeNull()
            ->addresses->toBeEmpty()
            ->consentMarketing->toBeTrue();
    });
});
