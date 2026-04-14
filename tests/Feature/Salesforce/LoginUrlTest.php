<?php

declare(strict_types=1);

use App\Salesforce\Enums\CacheKey;
use App\Salesforce\SalesforceApi;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

/*
 * Regression coverage for handling of absolute URLs consistent with Saloon v4's CVE response.
 *
 * In v3.0.0, login returned a fully-qualified URL, so our custom method, which used the
 * data-API connector with allowBaseUrlOverride = true happened to work.
 *
 * In v3.0.1 the endpoint is relative, and the data-API connector's base URL  prefixes it,
 * producing an invalid token URL that 404s. The failed login returned a response missing
 * 'instance_url', which poisoned the cache with an invalid value, causing every later
 * request to fail with cURL error 3 "No host part in the URL".
 */

beforeEach(function () {
    config()->set('services.salesforce.instances.nodificrm.url', 'https://test.salesforce.com');
    cache()->forget(CacheKey::NodifiCrmCredentials->value);
});

describe('Salesforce login URL', function () {
    it('sends the login request to the OAuth token endpoint on the configured host', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://my-instance.my.salesforce.com',
                'access_token' => 'test_access_token',
            ]),
        ]);

        app(SalesforceApi::class);

        $pendingRequest = Saloon::mockClient()->getLastPendingRequest();

        expect($pendingRequest->getUrl())
            ->toBe('https://test.salesforce.com/services/oauth2/token');
    });

    it('populates the instance url from the login response for subsequent requests', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://my-instance.my.salesforce.com',
                'access_token' => 'test_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 0,
                'records' => [],
            ]),
        ]);

        $salesforce = app(SalesforceApi::class);

        expect($salesforce->getInstanceUrl())
            ->toBe('https://my-instance.my.salesforce.com')
            ->and($salesforce->getConnector()->resolveBaseUrl())
            ->toBe('https://my-instance.my.salesforce.com/services/data/v51.0');

        try {
            $salesforce->executeQueryRaw('SELECT Id FROM User LIMIT 1');
        } catch (Throwable) {
            // response content not relevant to this test
        }

        $queryRequest = collect(Saloon::mockClient()->getRecordedResponses())
            ->map(fn ($response) => $response->getPendingRequest())
            ->first(fn ($request) => $request->getRequest() instanceof ExecuteQuery);

        expect($queryRequest->getUrl())
            ->toStartWith('https://my-instance.my.salesforce.com/services/data/v51.0/query');
    });

    it('throws when the login response is missing instance_url instead of poisoning the cache', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                // no 'instance_url' key — simulates a failed auth or malformed response
                'access_token' => 'test_access_token',
            ]),
        ]);

        expect(fn () => app(SalesforceApi::class))
            ->toThrow(RuntimeException::class);

        expect(cache()->has(CacheKey::NodifiCrmCredentials->value))
            ->toBeFalse();
    });

    it('throws when the login response returns a non-2xx status instead of poisoning the cache', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make(
                ['error' => 'invalid_grant', 'error_description' => 'authentication failure'],
                400,
            ),
        ]);

        expect(fn () => app(SalesforceApi::class))
            ->toThrow(RequestException::class);

        expect(cache()->has(CacheKey::NodifiCrmCredentials->value))
            ->toBeFalse();
    });
});
