<?php

declare(strict_types=1);

use App\Salesforce\Actions\FindUserByNodifiIdAction;
use App\Salesforce\Data\UserData;
use App\Salesforce\Exceptions\UnexpectedRecordsException;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

describe(FindUserByNodifiIdAction::class, function () {
    it('can find a user by id', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
            ExecuteQuery::class => MockResponse::fixture('salesforce/user/query_by_id'),
        ]);

        expect(app(FindUserByNodifiIdAction::class)->__invoke('1100642376895561728'))
            ->toBeInstanceOf(UserData::class)
            ->id->toBe('0059200000AvOPgAAN')
            ->email->toBe('test@nodifi.com')
            ->firstName->toBe('John')
            ->lastName->toBe('Doe')
            ->isActive->toBeTrue();
    });

    it('throws exception when user is not found', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
            ExecuteQuery::class => MockResponse::fixture('salesforce/user/query_no_results'),
        ]);

        expect(fn () => app(FindUserByNodifiIdAction::class)->__invoke('1100642376895561728'))
            ->toThrow(UnexpectedRecordsException::class, 'No `User` records found. 1 expected.');
    });
});
