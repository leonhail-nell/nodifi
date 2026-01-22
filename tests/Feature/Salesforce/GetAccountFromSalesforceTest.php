<?php

declare(strict_types=1);

use App\Salesforce\Actions\GetAccountFromSalesforceAction;
use App\Salesforce\Data\AccountData;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\GetRecord;
use Saloon\Exceptions\Request\Statuses\NotFoundException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

describe(GetAccountFromSalesforceAction::class, function () {
    it('can fetch an account from salesforce', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/fetch_auth'),
            GetRecord::class => MockResponse::fixture('salesforce/account/fetch_record'),
        ]);

        $account = app(GetAccountFromSalesforceAction::class)->__invoke('0019200000jDcahAAC');

        expect($account)
            ->toBeInstanceOf(AccountData::class)
            ->id->toBe('0019200000jDcahAAC')
            ->ownerId->toBeNull()
            ->brokerGroupId->toBeNull()
            ->brokerGroupName->toBeNull()
            ->mycrmId->toBeNull()
            ->email->toBeNull()
            ->entityType->toBeNull()
            ->phone->toBe('0402497654')
            ->name->toBe('Artisan Experiences Pty Ltd')
            ->companyName->toBeNull()
            ->abn->toBeNull()
            ->acn->toBeNull();
    });

    it('can fetch an account with specific fields from salesforce', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth_specified_fields'),
            GetRecord::class => MockResponse::fixture('salesforce/account/fetch_record_specified_fields'),
        ]);

        $account = app(GetAccountFromSalesforceAction::class)->__invoke('0019200000jDcahAAC', [
            'AccountName__c',
        ]);

        expect($account)
            ->toBeInstanceOf(AccountData::class)
            ->id->toBe('0019200000jDcahAAC')
            ->ownerId->toBeNull()
            ->brokerGroupId->toBeNull()
            ->brokerGroupName->toBeNull()
            ->name->toBe('Artisan Experiences Pty Ltd')
            ->mycrmId->toBeNull()
            ->email->toBeNull()
            ->entityType->toBeNull()
            ->phone->toBeNull()
            ->companyName->toBeNull()
            ->abn->toBeNull()
            ->acn->toBeNull();
    });

    it('can fetch an account with broker group and registration fields', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/fetch_auth_with_broker_group'),
            GetRecord::class => MockResponse::fixture('salesforce/account/fetch_record_with_broker_group'),
        ]);

        $account = app(GetAccountFromSalesforceAction::class)->__invoke('0019200000jDcahAAC');

        expect($account)
            ->toBeInstanceOf(AccountData::class)
            ->id->toBe('0019200000jDcahAAC')
            ->ownerId->toBe(123)
            ->brokerGroupId->toBe(456)
            ->brokerGroupName->toBe('Test Broker Group')
            ->mycrmId->toBeNull()
            ->email->toBeNull()
            ->entityType->toBe('Company')
            ->phone->toBe('0402497654')
            ->name->toBe('Artisan Experiences Pty Ltd')
            ->companyName->toBe('Artisan Experiences')
            ->abn->toBe('12345678901')
            ->acn->toBe('123456789');
    });

    it('bubbles up exceptions for identifiers not found', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth_not_found'),
            GetRecord::class => MockResponse::fixture('salesforce/account/fetch_record_not_found'),
        ]);

        app(GetAccountFromSalesforceAction::class)->__invoke('0039200000lVvn4AAC');
    })->throws(NotFoundException::class);
});
