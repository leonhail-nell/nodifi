<?php

declare(strict_types=1);

use App\Gateways\Salesforce\Fake\SalesforceMockHandler;
use myoutdeskllc\SalesforcePhp\SalesforceApi;
use Saloon\Config;
use Saloon\Enums\PipeOrder;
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

    // Try to make a request that doesn't match any patterns
    // This should be blocked by the mock gateway and return a mock error token
    $result = $salesforceApi->login(
        'unmatched@unknown.com',
        'password',
        'unknown_client_id',
        'unknown_client_secret'
    );

    // The result should be the mock error token, proving our mock is working
    // and blocking the request (preventing real API calls)
    expect($result)->toBe('MOCK_ERROR_TOKEN');
});
