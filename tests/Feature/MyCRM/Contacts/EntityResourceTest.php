<?php

declare(strict_types=1);

use App\MyCRM\Data\AddressData;
use App\MyCRM\Data\Contacts\ContactResultData;
use App\MyCRM\Data\Contacts\ContactSearchData;
use App\MyCRM\Data\Contacts\Entities\EntityContactData;
use App\MyCRM\Enums\AddressType;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\Enums\EntityType;
use App\MyCRM\Requests\Contacts\ContactEntitySearchRequest;
use App\MyCRM\Requests\Contacts\Entities\GetContactEntityRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\MyCrmFixture;
use Tests\TestCase;

uses(TestCase::class)->group('MyCRM');

describe('Entity resource', function () {
    it('can search for entity contacts', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/search-entity-auth'),
            ContactEntitySearchRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/search-entity-response'),
        ], userId: 1128015);

        expect($client->entities()->search(keyword: 'XXXX'))
            ->toBeInstanceOf(ContactSearchData::class)
            ->totalCount->toBe(152)
            ->results->{0}->toBeInstanceOf(ContactResultData::class)
            ->results->{0}->id->toBe(169793)
            ->results->{0}->name->toBe('xXXx')
            ->results->{0}->type->toBe(ContactType::Entity);
    });

    it('can fetch a single entity contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/get-business-auth'),
            GetContactEntityRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/get-business-response'),
        ], userId: 1128015);

        expect($client->entities()->get(390634))
            ->toBeInstanceOf(EntityContactData::class)
            ->id->toBe(390634)
            ->type->toBe(EntityType::Company)
            ->businessNumber->toBe('48 654 978 239')
            ->companyNumber->toBe('654 978 239')
            ->name->toBe('NXXXXXXXXXXXXXXXXXXXXXXXXXXy')
            ->companyName->toBe('Nick Test Company')
            ->industryCode->toBe('')
            ->addresses->toHaveCount(2)
            ->addresses->toContainOnlyInstancesOf(AddressData::class)
            ->addresses->{0}->streetNumber->toBe('78')
            ->addresses->{0}->streetName->toBe('Lancaster')
            ->addresses->{0}->streetType->toBe('Street')
            ->addresses->{0}->subLocality->toBe('')
            ->addresses->{0}->stateShortName->toBe('NSW')
            ->addresses->{0}->postalCode->toBe('2148')
            ->addresses->{0}->addressType->toBe(AddressType::CurrentAddress)
            ->dateIncorporated->toDateString()->toBe('2024-09-30')
            ->businessStartDate->toBeNull()
            ->notes->toBe('');
    });
});
