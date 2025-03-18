<?php

declare(strict_types=1);

use App\MyCRM\Data\Contacts\ContactResultData;
use App\MyCRM\Data\Contacts\ContactSearchData;
use App\MyCRM\Data\Contacts\People\PersonContactData;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\Requests\Contacts\ContactPersonSearchRequest;
use App\MyCRM\Requests\Contacts\GetContactPersonRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\MyCrmFixture;
use Tests\TestCase;

uses(TestCase::class)->group('MyCRM');

describe('Person resource', function () {
    it('can search for person contacts', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/search-person-auth'),
            ContactPersonSearchRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/search-person-response'),
        ], userId: 1128015);

        expect($client->people()->search(keyword: 'XXX'))
            ->toBeInstanceOf(ContactSearchData::class)
            ->totalCount->toBe(2916)
            ->results->{0}->toBeInstanceOf(ContactResultData::class)
            ->results->{0}->id->toBe(2499035)
            ->results->{0}->name->toBe('Chalice XXXXa')
            ->results->{0}->type->toBe(ContactType::Person);
    });

    it('can fetch a single person contact', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/contacts/get-person-auth'),
            GetContactPersonRequest::class => MockResponse::fixture('mycrm/nodifi/contacts/get-person-response'),
        ], userId: 1128015);

        expect($client->people()->get(10412457))
            ->toBeInstanceOf(PersonContactData::class)
            ->firstName->toBe('NickTest')
            ->middleName->toBe('')
            ->lastName->toBe('SXXXXXXXXXr')
            ->phoneNumber->toBe('+610555555555')
            ->email->toBe('')
            ->addresses->toHaveCount(0);
    });
});
