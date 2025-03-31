<?php

declare(strict_types=1);

use App\MyCRM\Data\AddressData;
use App\MyCRM\Data\Contacts\ContactResultData;
use App\MyCRM\Data\Contacts\ContactSearchData;
use App\MyCRM\Data\Contacts\Entities\CreateEntityData;
use App\MyCRM\Data\Contacts\Entities\EntityContactData;
use App\MyCRM\Data\Contacts\Entities\UpdateEntityData;
use App\MyCRM\Enums\AddressType;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\Enums\EntityType;
use App\MyCRM\Enums\LivingArrangementType;
use App\MyCRM\Enums\StateShortName;
use App\MyCRM\Requests\Contacts as Requests;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\MyCrmFixture;
use Tests\TestCase;

uses(TestCase::class)->group('MyCRM');

describe('Entity resource', function () {
    it('can create an entity contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/create-entity-auth'),
            Requests\CreateEntityContactRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/create-entity-response'),
        ], userId: 1128015);

        expect($client->entities()->create(new CreateEntityData(
            type: EntityType::Trust,
            businessNumber: '56756881314',
            companyNumber: '756881314',
            name: 'The Trustee for Loan Market Group Asset Finance Unit Trust',
            companyName: 'LMG Asset Finance',
            industryCode: null,
            email: 'lmgaf@nodifi.test',
            phoneNumber: '1800275564',
            notes: 'These are some notes',
            allocatedAdviserId: 1128015,
            addresses: [
                new AddressData(
                    streetNumber: '151',
                    streetName: 'Pirie',
                    streetType: 'Street',
                    subLocality: 'Adelaide',
                    stateShortName: StateShortName::SA,
                    postalCode: '5000',
                    addressType: AddressType::CurrentAddress,
                    useAsPostalAddress: false,
                    startDate: Date::parse('2024-08-01'),
                    endDate: null,
                    livingArrangementType: LivingArrangementType::Renting,
                ),
            ],
        )))
            ->id->toBe(402150)
            ->type->toBe(ContactType::Entity);
    });

    it('can search for entity contacts', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/search-entity-auth'),
            Requests\ContactEntitySearchRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/search-entity-response'),
        ], userId: 1128015);

        expect($client->entities()->search(keyword: 'Trustee for Loan Market'))
            ->toBeInstanceOf(ContactSearchData::class)
            ->totalCount->toBe(1)
            ->results->{0}->toBeInstanceOf(ContactResultData::class)
            ->results->{0}->id->toBe(402150)
            ->results->{0}->name->toBe('The Trustee for Loan Market Group Asset Finance Unit Trust')
            ->results->{0}->type->toBe(ContactType::Entity);
    });

    it('can fetch a single entity contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/get-business-auth'),
            Requests\GetContactEntityRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/get-business-response'),
        ], userId: 1128015);

        expect($client->entities()->get(402150))
            ->toBeInstanceOf(EntityContactData::class)
            ->id->toBe(402150)
            ->type->toBe(EntityType::Trust)
            ->businessNumber->toBe('56756881314')
            ->companyNumber->toBe('756881314')
            ->name->toBe('The Trustee for Loan Market Group Asset Finance Unit Trust')
            ->companyName->toBe('') // MyCRM doesn't set a company name for trust entities
            ->industryCode->toBe('')
            ->dateIncorporated->toBeNull()
            ->businessStartDate->toBeNull()
            ->notes->toBe('These are some notes')
            ->addresses->toHaveCount(1)
            ->addresses->toContainOnlyInstancesOf(AddressData::class)
            ->addresses->{0}->streetNumber->toBe('151')
            ->addresses->{0}->streetName->toBe('Pirie')
            ->addresses->{0}->streetType->toBe('Street')
            ->addresses->{0}->subLocality->toBe('Adelaide')
            ->addresses->{0}->stateShortName->toBe(StateShortName::SA)
            ->addresses->{0}->postalCode->toBe('5000')
            ->addresses->{0}->addressType->toBe(AddressType::CurrentAddress)
            ->addresses->{0}->useAsPostalAddress->toBeFalse()
            ->addresses->{0}->startDate->toBeNull()
            ->addresses->{0}->endDate->toBeNull()
            ->addresses->{0}->livingArrangementType->toBeNull();
    });

    it('can update an existing entity contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/update-business-auth'),
            Requests\UpdateEntityContactRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/update-business-response'),
        ], userId: 1128015);

        expect($client->entities()->update(402150, new UpdateEntityData(
            businessNumber: '12345678901',
            companyNumber: '345678901',
            name: 'A Testing Unit of Trust',
            companyName: 'Probably not used',
            industryCode: '',
            email: 'updated@nodifi.test',
            phoneNumber: '0498765432',
            notes: 'some updated notes',
        )))->toBeTrue();
    });

    it('can update segmentation records for an entity contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/update-business-segmentation-auth'),
            Requests\UpdateEntitySegmentationRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/update-business-segmentation-response'),
        ], userId: 1128015);

        expect($client->entities()->segmentation(402150, [
            'test segment 1',
            'test segment 2',
        ]))->toBeTrue();
    });
});
