<?php

declare(strict_types=1);

use App\Attributes\Webhook;
use App\Data\Data;
use App\Webhooks\Services\WebhookOpenApiFormatter;

beforeEach(function () {
    $this->formatter = app(WebhookOpenApiFormatter::class);
});

test('formats webhook with schema reference', function () {
    $webhookDefinitions = [
        'test.webhook' => [
            'webhook' => new Webhook('test.webhook', 'POST', 'Test webhook', 'application/json', ['Test']),
            'dataClass' => TestWebhookData::class,
            'reflection' => new ReflectionClass(TestWebhookData::class),
        ],
    ];

    $result = $this->formatter->formatWebhooks($webhookDefinitions);

    expect($result)->toHaveKey('test.webhook');
    $webhook = $result['test.webhook'];

    expect($webhook)->toHaveKey('post');
    expect($webhook['post']['description'])->toContain('Test webhook');
    expect($webhook['post']['tags'])->toBe(['Test']);

    // Check that request body uses schema reference
    $requestBody = $webhook['post']['requestBody'];
    expect($requestBody['required'])->toBeTrue();
    expect($requestBody['content'])->toHaveKey('application/json');

    $schema = $requestBody['content']['application/json']['schema'];
    expect($schema['$ref'])->toBe('#/components/schemas/TestWebhookData');
});

test('generates schema components', function () {
    $webhookDefinitions = [
        'test.webhook' => [
            'webhook' => new Webhook('test.webhook', 'POST', 'Test webhook'),
            'dataClass' => TestWebhookData::class,
            'reflection' => new ReflectionClass(TestWebhookData::class),
        ],
    ];

    $this->formatter->formatWebhooks($webhookDefinitions);
    $components = $this->formatter->getSchemaComponents();

    expect($components)->toHaveKey('TestWebhookData');

    $schema = $components['TestWebhookData'];
    expect($schema['type'])->toBe('object');
    expect($schema)->toHaveKey('properties');
    expect($schema['properties'])->toHaveKeys(['id', 'message']);
});

test('generates nested schema components', function () {
    $webhookDefinitions = [
        'nested.webhook' => [
            'webhook' => new Webhook('nested.webhook', 'POST', 'Nested webhook'),
            'dataClass' => NestedWebhookData::class,
            'reflection' => new ReflectionClass(NestedWebhookData::class),
        ],
    ];

    $this->formatter->formatWebhooks($webhookDefinitions);
    $components = $this->formatter->getSchemaComponents();

    // Should have both the main schema and the nested schema
    expect($components)->toHaveKeys(['NestedWebhookData', 'TestWebhookData']);

    // Check that the nested reference is properly set
    $nestedSchema = $components['NestedWebhookData'];
    expect($nestedSchema['properties']['nested'])->toBe([
        '$ref' => '#/components/schemas/TestWebhookData',
    ]);
});

test('generates webhook security schemes', function () {
    $webhookDefinitions = [
        'test.webhook' => [
            'webhook' => new Webhook('test.webhook', 'POST', 'Test webhook'),
            'dataClass' => TestWebhookData::class,
            'reflection' => new ReflectionClass(TestWebhookData::class),
        ],
    ];

    $securitySchemes = $this->formatter->generateWebhookSecuritySchemes($webhookDefinitions);

    expect($securitySchemes)->toHaveKey('webhookSignature');
    expect($securitySchemes['webhookSignature']['type'])->toBe('apiKey');
    expect($securitySchemes['webhookSignature']['in'])->toBe('header');
    expect($securitySchemes['webhookSignature']['name'])->toBe('X-Webhook-Signature');
});

test('handles multiple webhooks', function () {
    $webhookDefinitions = [
        'webhook.one' => [
            'webhook' => new Webhook('webhook.one', 'POST', 'First webhook'),
            'dataClass' => TestWebhookData::class,
            'reflection' => new ReflectionClass(TestWebhookData::class),
        ],
        'webhook.two' => [
            'webhook' => new Webhook('webhook.two', 'PUT', 'Second webhook'),
            'dataClass' => TestWebhookData::class,
            'reflection' => new ReflectionClass(TestWebhookData::class),
        ],
    ];

    $result = $this->formatter->formatWebhooks($webhookDefinitions);

    expect($result)->toHaveKeys(['webhook.one', 'webhook.two']);

    expect($result['webhook.one'])->toHaveKey('post');
    expect($result['webhook.two'])->toHaveKey('put');
});

// Test Data Classes

class TestWebhookData extends Data
{
    public function __construct(
        public int $id,
        public string $message,
    ) {}
}

class NestedWebhookData extends Data
{
    public function __construct(
        public int $id,
        public TestWebhookData $nested,
    ) {}
}
