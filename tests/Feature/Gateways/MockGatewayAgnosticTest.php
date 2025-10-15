<?php

declare(strict_types=1);

use App\Gateways\MockGatewayServiceProvider;
use App\Gateways\Salesforce\Fake\SalesforceMockHandler;
use Saloon\Config;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

beforeEach(function () {
    Config::clearGlobalMiddleware();
});

afterEach(function () {
    Config::clearGlobalMiddleware();
});

it('service provider handles no integrations configured', function () {
    config(['mock-gateways.integrations' => []]);

    new MockGatewayServiceProvider($this->app)->boot();

    // Should not register any middleware
    expect(Config::globalMiddleware()->getRequestPipeline()->getPipes())->toBeEmpty();
});

it('service provider handles disabled integrations', function () {
    config([
        'mock-gateways.integrations' => [
            'salesforce' => [
                'enabled' => false,
                'handlers' => [SalesforceMockHandler::class],
            ],
        ],
    ]);

    new MockGatewayServiceProvider($this->app)->boot();

    // Should not register any handlers since integration is disabled
    expect(Config::globalMiddleware()->getRequestPipeline()->getPipes())->toBeEmpty();
});

it('service provider handles multiple integrations', function () {
    config([
        'mock-gateways.integrations' => [
            'salesforce' => [
                'enabled' => true,
                'log_requests' => false,
                'handlers' => [SalesforceMockHandler::class],
            ],
            'future_integration' => [
                'enabled' => false, // Disabled for now
                'log_requests' => true,
                'handlers' => [], // No handlers yet
            ],
        ],
    ]);

    new MockGatewayServiceProvider($this->app)->boot();

    // Only Salesforce should be registered since future_integration is disabled
    expect(Config::globalMiddleware()->getRequestPipeline()->getPipes())
        ->toHaveCount(1)
        ->{0}->name->toBe('mock_gateway_app_gateways_salesforce_fake_salesforcemockhandler');
});

it('service provider skips invalid handlers gracefully', function () {
    config([
        'mock-gateways.integrations' => [
            'salesforce' => [
                'enabled' => true,
                'log_requests' => false,
                'handlers' => [
                    SalesforceMockHandler::class, // Valid
                    'NonExistentHandler', // Invalid - doesn't exist
                    stdClass::class, // Invalid - doesn't implement interface
                ],
            ],
        ],
    ]);

    new MockGatewayServiceProvider($this->app)->boot();

    // Should only register the valid handler without errors
    expect(Config::globalMiddleware()->getRequestPipeline()->getPipes())
        ->toHaveCount(1)
        ->{0}->name->toBe('mock_gateway_app_gateways_salesforce_fake_salesforcemockhandler');
});

it('service provider handles missing handlers array', function () {
    config([
        'mock-gateways.integrations' => [
            'salesforce' => [
                'enabled' => true,
                'log_requests' => false,
                // No 'handlers' key
            ],
        ],
    ]);

    new MockGatewayServiceProvider($this->app)->boot();

    // Should handle gracefully with no handlers registered
    expect(Config::globalMiddleware()->getRequestPipeline()->getPipes())->toBeEmpty();
});

it('service provider registers multiple handlers for single integration', function () {
    config([
        'mock-gateways.integrations' => [
            'salesforce' => [
                'enabled' => true,
                'log_requests' => false,
                'handlers' => [
                    SalesforceMockHandler::class,
                    SalesforceMockHandler::class, // Same handler twice for testing
                ],
            ],
        ],
    ]);

    new MockGatewayServiceProvider($this->app)->boot();

    // Should only register the handler once (duplicates filtered out)
    expect(Config::globalMiddleware()->getRequestPipeline()->getPipes())
        ->toHaveCount(1)
        ->{0}->name->toBe('mock_gateway_app_gateways_salesforce_fake_salesforcemockhandler');
});

it('service provider registers handlers for multiple enabled integrations', function () {
    // This test demonstrates how it would work with future integrations
    config([
        'mock-gateways.integrations' => [
            'salesforce' => [
                'enabled' => true,
                'log_requests' => false,
                'handlers' => [SalesforceMockHandler::class],
            ],
            'equifax' => [
                'enabled' => true,
                'log_requests' => true,
                'handlers' => [SalesforceMockHandler::class], // Using same handler for demo
            ],
        ],
    ]);

    new MockGatewayServiceProvider($this->app)->boot();

    // Should only register the handler once (duplicates filtered out across integrations)
    expect(Config::globalMiddleware()->getRequestPipeline()->getPipes())
        ->toHaveCount(1)
        ->{0}->name->toBe('mock_gateway_app_gateways_salesforce_fake_salesforcemockhandler');
});

it('service provider filters out handlers that are already registered', function () {
    // First registration
    config([
        'mock-gateways.integrations' => [
            'salesforce' => [
                'enabled' => true,
                'log_requests' => false,
                'handlers' => [SalesforceMockHandler::class],
            ],
        ],
    ]);

    new MockGatewayServiceProvider($this->app)->boot();

    // Verify first registration
    expect(Config::globalMiddleware()->getRequestPipeline()->getPipes())
        ->toHaveCount(1)
        ->{0}->name->toBe('mock_gateway_app_gateways_salesforce_fake_salesforcemockhandler');

    // Second registration with same handler
    config([
        'mock-gateways.integrations' => [
            'equifax' => [
                'enabled' => true,
                'log_requests' => false,
                'handlers' => [SalesforceMockHandler::class], // Same handler
            ],
        ],
    ]);

    new MockGatewayServiceProvider($this->app)->boot();

    // Should still only have one handler (duplicate filtered out)
    expect(Config::globalMiddleware()->getRequestPipeline()->getPipes())
        ->toHaveCount(1)
        ->{0}->name->toBe('mock_gateway_app_gateways_salesforce_fake_salesforcemockhandler');
});
