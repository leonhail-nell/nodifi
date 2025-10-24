<?php

declare(strict_types=1);

use App\Salesforce\Actions\SalesforceAction;
use App\Salesforce\Enums\CacheKey;
use App\Salesforce\Enums\SalesforceObject;
use App\Salesforce\Exceptions\UnexpectedRecordsException;
use Illuminate\Support\Facades\Crypt;
use myoutdeskllc\SalesforcePhp\Connectors\SalesforceApiConnector;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use myoutdeskllc\SalesforcePhp\SalesforceApi;
use Saloon\Exceptions\NoMockResponseFoundException;
use Saloon\Http\Auth\TokenAuthenticator;
use Saloon\Http\Faking\MockResponse;
use Tests\SalesforceFixture;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

describe(SalesforceApi::class, function () {
    it('resolves default api connection from container', function () {
        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/container_auth'),
        ]);

        $salesforce = app(SalesforceApi::class);

        expect($salesforce)
            ->getConnector()->toBeInstanceOf(SalesforceApiConnector::class)
            ->and($salesforce->getConnector()->getAuthenticator())
            ->toBeInstanceOf(TokenAuthenticator::class)
            ->token->toBe('REDACTED');
    });

    it('uses cached access token when available', function () {
        cache()->put(CacheKey::NodifiCrmCredentials->value, Crypt::encrypt([
            'token' => 'cached_access_token',
            'instance_url' => 'https://salesforce.test/cached',
        ]));

        Saloon::fake([]);

        $salesforce = app(SalesforceApi::class);

        expect($salesforce)
            ->getConnector()->toBeInstanceOf(SalesforceApiConnector::class)
            ->getConnector()->resolveBaseUrl()->toStartWith('https://salesforce.test/cached')
            ->and($salesforce->getConnector()->getAuthenticator())
            ->toBeInstanceOf(TokenAuthenticator::class)
            ->token->toBe('cached_access_token');

        Saloon::assertNothingSent();
    });

    it('gracefully handles an action with no object set', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'test_access_token',
            ]),
        ]);

        (new class(app(SalesforceApi::class)) extends SalesforceAction
        {
            public function __invoke()
            {
                $this->getObject('abc123', []);
            }
        })->__invoke();
    })->throws(RuntimeException::class);

    it('gracefully handles an action with unhandled object set', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'test_access_token',
            ]),
        ]);

        (new class(app(SalesforceApi::class)) extends SalesforceAction
        {
            protected SalesforceObject $object = SalesforceObject::Contact;

            public function __invoke()
            {
                $this->getObject('abc123', []);
            }
        })->__invoke();
    })->throws(NoMockResponseFoundException::class);

    it('handles a response that does not have one matching record', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'test_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 2,
                'records' => [
                    ['Id' => 'abc123', 'Name' => 'Michael'],
                    ['Id' => 'abc123', 'Name' => 'Sam'],
                ],
            ]),
        ]);

        (new class(app(SalesforceApi::class)) extends SalesforceAction
        {
            protected SalesforceObject $object = SalesforceObject::Contact;

            public function __invoke()
            {
                $response = $this->executeQueryRaw("SELECT Id, Name FROM Contact WHERE Id = 'abc123'");

                $this->ensureOneRecordExists($response);
            }
        })->__invoke();
    })->throws(UnexpectedRecordsException::class, '2 `Contact` records found. 1 expected.');

    it('handles a response that does not have multiple matching record', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'test_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 2,
                'records' => [
                    ['Id' => 'abc123', 'Name' => 'Michael'],
                    ['Id' => 'abc123', 'Name' => 'Sam'],
                ],
            ]),
        ]);

        (new class(app(SalesforceApi::class)) extends SalesforceAction
        {
            protected SalesforceObject $object = SalesforceObject::Contact;

            public function __invoke()
            {
                $response = $this->executeQueryRaw("SELECT Id, Name FROM Contact WHERE Id = 'abc123'");

                $this->ensureRecordCountMatches($response, 3);
            }
        })->__invoke();
    })->throws(UnexpectedRecordsException::class, '2 `Contact` records found. 3 expected.');

    it('handles a response that does not matching records', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'test_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 0,
                'records' => [],
            ]),
        ]);

        (new class(app(SalesforceApi::class)) extends SalesforceAction
        {
            protected SalesforceObject $object = SalesforceObject::Contact;

            public function __invoke()
            {
                $response = $this->executeQueryRaw("SELECT Id, Name FROM Contact WHERE Id = 'abc123'");

                $this->ensureOneRecordExists($response);
            }
        })->__invoke();
    })->throws(UnexpectedRecordsException::class, 'No `Contact` records found. 1 expected.');
});
