<?php

declare(strict_types=1);

use App\MyCRM\Data\AddressData;
use App\MyCRM\Data\Contacts\ContactResultData;
use App\MyCRM\Data\Contacts\ContactSearchData;
use App\MyCRM\Data\Contacts\People\CreatePersonData;
use App\MyCRM\Data\Contacts\People\PersonContactData;
use App\MyCRM\Data\Contacts\People\UpdatePersonData;
use App\MyCRM\Enums\AddressType;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\Enums\Gender;
use App\MyCRM\Enums\LivingArrangementType;
use App\MyCRM\Enums\StateShortName;
use App\MyCRM\Requests\Contacts\ContactPersonSearchRequest;
use App\MyCRM\Requests\Contacts\CreatePersonContactRequest;
use App\MyCRM\Requests\Contacts\GetContactPersonRequest;
use App\MyCRM\Requests\Contacts\UpdatePersonContactRequest;
use App\MyCRM\Requests\Contacts\UpdatePersonSegmentationRequest;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\MyCrmFixture;
use Tests\TestCase;

uses(TestCase::class)->group('MyCRM');

describe('Person resource', function () {
    it('can create a person contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/create-person-auth'),
            CreatePersonContactRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/create-person-response'),
        ], userId: 1128015);

        expect($client->people()->create(new CreatePersonData(
            email: 'person.contact@nodifi.test',
            allocatedAdviserId: 1128015,
            gender: Gender::Male,
            mobilePhone: '0498765432',
            firstName: 'Person',
            middleName: 'Testing',
            lastName: 'Things',
            dateOfBirth: Date::parse('1991-01-02'),
            title: 'Mr',
            addresses: [
                new AddressData(
                    streetNumber: '123',
                    streetName: 'Testing',
                    streetType: 'Street',
                    subLocality: 'Adelaide',
                    stateShortName: StateShortName::SA,
                    postalCode: '5000',
                    addressType: AddressType::CurrentAddress,
                    useAsPostalAddress: true,
                    startDate: Date::parse('2000-01-01'),
                    endDate: null,
                    livingArrangementType: LivingArrangementType::OwnHomeMortgage,
                ),
            ]
        )))->id->toBe(10769936);
    });

    it('can search for person contacts', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/search-person-auth'),
            ContactPersonSearchRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/search-person-response'),
        ], userId: 1128015);

        expect($client->people()->search(keyword: 'Person Testing'))
            ->toBeInstanceOf(ContactSearchData::class)
            ->totalCount->toBe(1)
            ->results->{0}->toBeInstanceOf(ContactResultData::class)
            ->results->{0}->id->toBe(10769936)
            ->results->{0}->name->toBe('Person Things')
            ->results->{0}->type->toBe(ContactType::Person);
    });

    it('can fetch a single person contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/get-person-auth'),
            GetContactPersonRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/get-person-response'),
        ], userId: 1128015);

        expect($client->people()->get(10769936))
            ->toBeInstanceOf(PersonContactData::class)
            ->firstName->toBe('Person')
            ->middleName->toBe('Testing')
            ->lastName->toBe('Things')
            ->gender->toBe(Gender::Male)
            ->phoneNumber->toBe('0498765432')
            ->email->toBe('person.contact@nodifi.test')
            ->addresses->toHaveCount(2)
            ->addresses->toContainOnlyInstancesOf(AddressData::class)
            ->addresses->{0}->streetNumber->toBe('123')
            ->addresses->{0}->streetName->toBe('Testing')
            ->addresses->{0}->streetType->toBe('Street')
            ->addresses->{0}->subLocality->toBe('Adelaide')
            ->addresses->{0}->stateShortName->toBe(StateShortName::SA)
            ->addresses->{0}->addressType->toBe(AddressType::CurrentAddress);
    });

    it('can update an existing person contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/update-person-auth'),
            UpdatePersonContactRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/update-person-response'),
        ], userId: 1128015);

        expect($client->people()->update(10769936, new UpdatePersonData(
            email: 'contact.person@nodifi.test',
            mobilePhone: '0498765432',
            firstName: 'Testing',
            middleName: 'Things',
            lastName: "O'Person",
            dateOfBirth: Date::parse('0001-01-01'),
            title: '',
            gender: Gender::Male,
            consentMarketing: true,
            electronicMessaging: true,
            privacyActSigned: true,
            thirdPartyDisclosure: true,
        )))->toBeTrue();
    });

    it('can update segmentation records for a person contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/update-person-segmentation-auth'),
            UpdatePersonSegmentationRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/update-person-segmentation-response'),
        ], userId: 1128015);

        expect($client->people()->segmentation(10769936, [
            'test segment 1',
            'test segment 2',
        ]))->toBeTrue();
    });
});
