<?php

declare(strict_types=1);

use App\Gateways\Salesforce\Fake\SalesforceMockHandler;
use App\Salesforce\SalesforceApi;
use Saloon\Config;
use Saloon\Enums\PipeOrder;
use Saloon\Exceptions\Request\ClientException;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

beforeEach(function () {
    // Clear the stray request prevention for this test since we're using our own mock system
    Config::clearGlobalMiddleware();

    // Manually register our mock handler middleware
    Config::globalMiddleware()->onRequest(
        app(SalesforceMockHandler::class),
        'salesforce_mock_handler',
        PipeOrder::FIRST
    );
});

afterEach(function () {
    // Clear global middleware to prevent interference between tests
    Config::clearGlobalMiddleware();
});

it('works with mock gateway for find contact action', function () {
    // Create a SalesforceApi instance
    $salesforceApi = new SalesforceApi('https://test.salesforce.com', 'v51.0');

    // Attempt to login with mock credentials - this should work via the mock
    $token = $salesforceApi->login(
        'test@success.com',
        'password',
        'mock_client_id',
        'mock_client_secret'
    );

    expect($token)->toStartWith('MOCK_ACCESS_TOKEN_');
});

it('works for different mock patterns scenarios', function () {
    // Test different authentication scenarios
    $salesforceApi = new SalesforceApi('https://test.salesforce.com', 'v51.0');

    // Test successful login - this should work via the mock
    $token = $salesforceApi->login(
        'test@success.com',
        'password',
        'mock_client_id',
        'mock_client_secret'
    );

    expect($token)->not->toBeEmpty();
});

it('blocks unmatched requests through mock gateway', function () {
    $salesforceApi = new SalesforceApi('https://test.salesforce.com', 'v51.0');

    // Try to make a request that doesn't match any patterns.
    // The mock gateway responds with a 400 error payload; our login() now
    // calls `->throw()`, surfacing the error instead of silently returning
    // the mock error token (which would mask real auth failures in prod).
    $salesforceApi->login(
        'unmatched@unknown.com',
        'password',
        'unknown_client_id',
        'unknown_client_secret'
    );
})->throws(ClientException::class);
