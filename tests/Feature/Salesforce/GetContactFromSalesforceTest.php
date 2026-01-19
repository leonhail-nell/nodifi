<?php

declare(strict_types=1);

use App\Salesforce\Actions\GetContactFromSalesforceAction;
use App\Salesforce\Data\CampaignData;
use App\Salesforce\Data\ContactData;
use App\Salesforce\Exceptions\UnexpectedRecordsException;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

describe(GetContactFromSalesforceAction::class, function () {
    it('can fetch a contact from salesforce', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth'),
            ExecuteQuery::class => MockResponse::fixture('salesforce/contact/fetch_record'),
        ]);

        $contact = app(GetContactFromSalesforceAction::class)->__invoke('0039200000lVvn4AAC');

        expect($contact)
            ->toBeInstanceOf(ContactData::class)
            ->id->toBe('0039200000lVvn4AAC')
            ->brokerGroupId->toBe(1059)
            ->ownerId->toBe(890498)
            ->mycrmId->toBeNull()
            ->firstName->toBe('Michael')
            ->middleName->toBeNull()
            ->lastName->toBe('Dyrynda')
            ->phone->toBeNull()
            ->mobilePhone->toBe('0402497654')
            ->birthdate->toBeNull()
            ->title->toBe('Director')
            ->campaigns->toHaveCount(1)
            ->campaigns->toContainOnlyInstancesOf(CampaignData::class)
            ->campaigns->{0}->name->toBe('Asset Finance: Business Newsletter');
    });

    it('can fetch a contact with specific fields from salesforce', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth_specified_fields'),
            ExecuteQuery::class => MockResponse::fixture('salesforce/contact/fetch_record_specified_fields'),
        ]);

        $contact = app(GetContactFromSalesforceAction::class)->__invoke('0039200000lVvn4AAC', [
            'FirstName',
            'LastName',
        ]);

        expect($contact)
            ->toBeInstanceOf(ContactData::class)
            ->id->toBe('0039200000lVvn4AAC')
            ->mycrmId->toBeNull()
            ->firstName->toBe('Michael')
            ->lastName->toBe('Dyrynda')
            ->middleName->toBeNull()
            ->birthdate->toBeNull()
            ->title->toBeNull()
            ->campaigns->toHaveCount(1);
    });

    it('bubbles up exceptions for identifiers not found', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/contact/auth_not_found'),
            ExecuteQuery::class => MockResponse::fixture('salesforce/contact/fetch_record_not_found'),
        ]);

        app(GetContactFromSalesforceAction::class)->__invoke('0019200000jDcahAAC');
    })->throws(UnexpectedRecordsException::class, 'No `Contact` records found. 1 expected.');
});
