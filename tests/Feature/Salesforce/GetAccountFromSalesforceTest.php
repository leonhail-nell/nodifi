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
            ->mycrmId->toBeNull()
            ->email->toBeNull()
            ->entityType->toBeNull()
            ->phone->toBe('0402497654')
            ->name->toBe('Artisan Experiences Pty Ltd')
            ->companyName->toBeNull();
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
            ->name->toBe('Artisan Experiences Pty Ltd')
            ->mycrmId->toBeNull()
            ->email->toBeNull()
            ->entityType->toBeNull()
            ->phone->toBeNull()
            ->companyName->toBeNull();
    });

    it('bubbles up exceptions for identifiers not found', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth_not_found'),
            GetRecord::class => MockResponse::fixture('salesforce/account/fetch_record_not_found'),
        ]);

        app(GetAccountFromSalesforceAction::class)->__invoke('0039200000lVvn4AAC');
    })->throws(NotFoundException::class);
});
