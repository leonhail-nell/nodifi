<?php

declare(strict_types=1);

use App\Salesforce\Actions\GetAccountFromSalesforceAction;
use App\Salesforce\Data\AccountData;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

describe(GetAccountFromSalesforceAction::class, function () {
    it('returns all accounts owned by the given broker group', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 2,
                'done' => true,
                'records' => [
                    [
                        'attributes' => ['type' => 'Account'],
                        'Id' => 'SF_ACCOUNT_ONE',
                        'LastModifiedDate' => '2025-06-01T00:00:00.000+0000',
                        'Owner' => ['NodifiUserId__c' => '1', 'BrokerGroupId__c' => '42'],
                        'OwnerBrokerGroup__c' => 'Test Group',
                        'AccountName__c' => 'Org One',
                        'IsIntroducer__c' => true,
                        'AgreementType__c' => 'Private - Paid',
                    ],
                    [
                        'attributes' => ['type' => 'Account'],
                        'Id' => 'SF_ACCOUNT_TWO',
                        'LastModifiedDate' => '2025-07-01T00:00:00.000+0000',
                        'Owner' => ['NodifiUserId__c' => '1', 'BrokerGroupId__c' => '42'],
                        'OwnerBrokerGroup__c' => 'Test Group',
                        'AccountName__c' => 'Org Two',
                        'IsIntroducer__c' => false,
                    ],
                ],
            ], 200),
        ]);

        $accounts = app(GetAccountFromSalesforceAction::class)->findAllByOwnerBrokerGroupId('42');

        expect($accounts)
            ->toHaveCount(2)
            ->each->toBeInstanceOf(AccountData::class);

        expect($accounts->first())
            ->id->toBe('SF_ACCOUNT_ONE')
            ->lastModifiedDate?->toDateString()->toBe('2025-06-01');
    });

    it('returns an empty collection when no accounts match', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/account/auth'),
            ExecuteQuery::class => MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []], 200),
        ]);

        $accounts = app(GetAccountFromSalesforceAction::class)->findAllByOwnerBrokerGroupId('42');

        expect($accounts)->toBeEmpty();
    });
});
