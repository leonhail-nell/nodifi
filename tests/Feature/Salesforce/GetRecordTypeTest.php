<?php

declare(strict_types=1);

use App\Salesforce\Actions\GetRecordTypeAction;
use App\Salesforce\Data\RecordTypeData;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

describe(GetRecordTypeAction::class, function () {
    it('can get a record type by object and developer name', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/record_type/auth'),
            ExecuteQuery::class => MockResponse::fixture('salesforce/record_type/query_lead_standard'),
        ]);

        $recordType = app(GetRecordTypeAction::class)->__invoke('Lead', 'Standard_Lead');

        expect($recordType)
            ->toBeInstanceOf(RecordTypeData::class)
            ->id->toBe('0129200000AvOPgAAN')
            ->name->toBe('Standard Lead')
            ->developerName->toBe('Standard_Lead')
            ->sobjectType->toBe('Lead')
            ->isActive->toBeTrue();
    });

    it('returns null when record type is not found', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/record_type/auth'),
            ExecuteQuery::class => MockResponse::fixture('salesforce/user/query_no_results'), // Reuse empty result fixture
        ]);

        $recordType = app(GetRecordTypeAction::class)->__invoke('Lead', 'NonExistent');

        expect($recordType)->toBeNull();
    });
});
