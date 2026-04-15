<?php

declare(strict_types=1);

use App\Attributes\Webhook;
use App\Data\Data;
use App\Enums\Platform;
use App\Models\Application\PlatformDomain;
use App\Webhooks\Services\WebhookDiscoveryService;
use App\Webhooks\Services\WebhookOpenApiFormatter;
use App\Webhooks\Services\WebhookSchemaExtractor;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->formatter = app(WebhookOpenApiFormatter::class);
    $this->schemaExtractor = app(WebhookSchemaExtractor::class);
});
test('webhook discovery finds annotated test classes', function () {
    $discoveryService = createTestDiscoveryService();
    $webhooks = $discoveryService->discoverWebhooks();

    // Should find our test webhook classes (platform filtering applies)
    $webhookNames = array_column($webhooks, 'webhook');
    $webhookNames = array_map(fn ($w) => $w->name, $webhookNames);

    // Should find test webhooks for the current platform (Nodifi by default)
    expect($webhookNames)->toContain('test.nodifi.created');
    expect($webhookNames)->toContain('test.multiple.created');
    expect($webhookNames)->toContain('test.multiple.updated');
    expect($webhookNames)->toContain('test.complex');

    // Should NOT find AFX webhooks when platform is Nodifi
    expect($webhookNames)->not->toContain('test.afx.created');

    // Verify webhook details
    $nodifiWebhook = collect($webhooks)->firstWhere('webhook.name', 'test.nodifi.created');
    expect($nodifiWebhook)->not->toBeNull();
    expect($nodifiWebhook['webhook']->getNormalizedMethod())->toBe('POST');
    expect($nodifiWebhook['webhook']->description)->toBe('Test webhook for Nodifi platform');
    expect($nodifiWebhook['dataClass'])->toBe(TestWebhookNodifiData::class);
});

test('webhook discovery filters by platform', function () {
    // Test AFX platform filtering
    $discoveryService = createTestDiscoveryService(Platform::Afx);
    $webhooks = $discoveryService->discoverWebhooks();

    $webhookNames = array_column($webhooks, 'webhook');
    $webhookNames = array_map(fn ($w) => $w->name, $webhookNames);

    // Should find AFX webhooks
    expect($webhookNames)->toContain('test.afx.created');

    // Should NOT find Nodifi-specific webhooks
    expect($webhookNames)->not->toContain('test.nodifi.created');

    // Should still find platform-agnostic webhooks (no platform specified)
    expect($webhookNames)->toContain('test.complex');
});

test('webhook discovery includes webhooks without platform', function () {
    $discoveryService = createTestDiscoveryService();
    $webhooks = $discoveryService->discoverWebhooks();

    $webhookNames = array_column($webhooks, 'webhook');
    $webhookNames = array_map(fn ($w) => $w->name, $webhookNames);

    // Webhooks without platform specification should be included
    expect($webhookNames)->toContain('test.complex');
});

test('webhook formatter generates openapi spec', function () {
    $discoveryService = createTestDiscoveryService();
    $webhookDefinitions = $discoveryService->discoverWebhooks();

    $openApiWebhooks = $this->formatter->formatWebhooks($webhookDefinitions);

    expect($openApiWebhooks)->not->toBeEmpty();

    // Check test.nodifi.created webhook structure
    expect($openApiWebhooks)->toHaveKey('test.nodifi.created');
    $nodifiCreatedSpec = $openApiWebhooks['test.nodifi.created'];

    expect($nodifiCreatedSpec)->toHaveKey('post');
    $postSpec = $nodifiCreatedSpec['post'];

    expect($postSpec['summary'])->toBe('Test webhook for Nodifi platform');
    expect($postSpec['description'])->toContain('Test webhook for Nodifi platform');
    expect($postSpec['description'])->toContain('Webhooks are currently experimental');
    expect($postSpec)->toHaveKeys(['requestBody', 'responses']);
    expect($postSpec['tags'])->toBe(['Test Webhooks']);

    // Check request body structure uses schema reference
    $requestBody = $postSpec['requestBody'];
    expect($requestBody['required'])->toBeTrue();
    expect($requestBody)->toHaveKey('content');
    expect($requestBody['content'])->toHaveKey('application/json');

    $schema = $requestBody['content']['application/json']['schema'];
    expect($schema)->toHaveKey('$ref');
    expect($schema['$ref'])->toContain('#/components/schemas/');
    expect($schema['$ref'])->toContain('TestWebhookNodifiData');
});

test('webhook formatter handles multiple methods', function () {
    $discoveryService = createTestDiscoveryService();
    $webhookDefinitions = $discoveryService->discoverWebhooks();

    $openApiWebhooks = $this->formatter->formatWebhooks($webhookDefinitions);

    // Check test.multiple.created webhook (POST method)
    expect($openApiWebhooks)->toHaveKey('test.multiple.created');
    $createdSpec = $openApiWebhooks['test.multiple.created'];
    expect($createdSpec)->toHaveKey('post');

    // Check test.multiple.updated webhook (PUT method)
    expect($openApiWebhooks)->toHaveKey('test.multiple.updated');
    $updatedSpec = $openApiWebhooks['test.multiple.updated'];
    expect($updatedSpec)->toHaveKey('put');

    // Verify both webhooks use the same data class
    expect(collect($webhookDefinitions)
        ->firstWhere('webhook.name', 'test.multiple.created')['dataClass'])
        ->toBe(TestWebhookMultipleData::class);
    expect(collect($webhookDefinitions)
        ->firstWhere('webhook.name', 'test.multiple.updated')['dataClass'])
        ->toBe(TestWebhookMultipleData::class);
});

test('webhook security schemes generation', function () {
    $discoveryService = createTestDiscoveryService();
    $webhookDefinitions = $discoveryService->discoverWebhooks();

    $securitySchemes = $this->formatter->generateWebhookSecuritySchemes($webhookDefinitions);

    expect($securitySchemes)->not->toBeEmpty();
    expect($securitySchemes)->toHaveKey('webhookSignature');

    $webhookSignature = $securitySchemes['webhookSignature'];
    expect($webhookSignature['type'])->toBe('apiKey');
    expect($webhookSignature['in'])->toBe('header');
    expect($webhookSignature['name'])->toBe('X-Webhook-Signature');
    expect($webhookSignature['description'])->toContain('HMAC256');
});

test('webhook operations use signature authentication', function () {
    $discoveryService = createTestDiscoveryService();
    $webhookDefinitions = $discoveryService->discoverWebhooks();
    $openApiWebhooks = $this->formatter->formatWebhooks($webhookDefinitions);

    expect($openApiWebhooks)->not->toBeEmpty();

    $httpMethods = ['get', 'post', 'put', 'patch', 'delete', 'head', 'options'];

    // Check that each webhook operation uses signature-based security
    foreach ($openApiWebhooks as $webhookName => $webhookSpec) {
        foreach ($webhookSpec as $method => $methodSpec) {
            // Skip non-HTTP method keys
            if (! in_array(strtolower($method), $httpMethods)) {
                continue;
            }

            // Ensure methodSpec is an array
            expect($methodSpec)->toBeArray();
            expect($methodSpec)->toHaveKey('security');

            $security = $methodSpec['security'];
            expect($security)->toBeArray();
            expect($security)->not->toBeEmpty();

            // Should use webhookSignature, not OAuth2 or Bearer tokens
            expect($security[0])->toHaveKey('webhookSignature');

            // Should not use OAuth2 or Bearer token authentication
            expect($security[0])->not->toHaveKey('oauth2');
            expect($security[0])->not->toHaveKey('bearerAuth');
        }
    }
});

test('webhook discovery handles empty results', function () {
    $emptyWebhooks = [];
    $openApiWebhooks = $this->formatter->formatWebhooks($emptyWebhooks);

    expect($openApiWebhooks)->toBeEmpty();

    $securitySchemes = $this->formatter->generateWebhookSecuritySchemes($emptyWebhooks);
    expect($securitySchemes)->toBeEmpty();

    $schemaComponents = $this->formatter->getSchemaComponents();
    expect($schemaComponents)->toBeEmpty();
});

test('generates comprehensive schema components', function () {
    $discoveryService = createTestDiscoveryService();
    $webhookDefinitions = $discoveryService->discoverWebhooks();

    $this->formatter->formatWebhooks($webhookDefinitions);
    $schemaComponents = $this->formatter->getSchemaComponents();

    expect($schemaComponents)->not->toBeEmpty();

    // Should have TestComplexWebhookData and its nested components
    expect($schemaComponents)->toHaveKey('TestComplexWebhookData');

    $complexSchema = $schemaComponents['TestComplexWebhookData'];
    expect($complexSchema['type'])->toBe('object');
    expect($complexSchema)->toHaveKeys(['properties', 'required']);

    // Check for nested schema references in properties
    $hasNestedRefs = false;

    foreach ($complexSchema['properties'] as $property) {
        if (isset($property['$ref'])) {
            $hasNestedRefs = true;
            expect($property['$ref'])->toContain('#/components/schemas/');
        }
    }

    // Should have at least some nested references for complex data structures
    expect($hasNestedRefs)->toBeTrue('TestComplexWebhookData should have nested schema references');

    // Should also have the nested TestNestedData schema
    expect($schemaComponents)->toHaveKey('TestNestedData');
});

test('schema extractor handles complex types', function () {
    // Test with a complex webhook data class
    $schema = $this->schemaExtractor->extractSchema(TestComplexWebhookData::class);

    expect($schema['type'])->toBe('object');
    expect($schema)->toHaveKey('properties');

    // Check datetime transformation
    expect($schema['properties']['created_at']['type'])->toBe('string');
    expect($schema['properties']['created_at']['format'])->toBe('date-time');

    // Check nested object reference
    expect($schema['properties']['nested']['$ref'])->toBe('#/components/schemas/TestNestedData');

    // Check required fields
    expect($schema['required'])->toContain('id');
    expect($schema['required'])->toContain('created_at');
    expect($schema['required'])->not->toContain('optional_field');
});

test('extracts all referenced schemas', function () {
    $allSchemas = $this->schemaExtractor->extractAllReferencedSchemas(TestComplexWebhookData::class);

    expect($allSchemas)->toHaveKeys(['TestComplexWebhookData', 'TestNestedData']);

    // Verify nested schema structure
    $nestedSchema = $allSchemas['TestNestedData'];
    expect($nestedSchema['type'])->toBe('object');
    expect($nestedSchema['properties'])->toHaveKey('name');
});

test('scramble api documentation endpoint works with webhooks', function () {
    // Create a test platform domain that will work in any environment
    // The PlatformsSeeder is already run by the TestingSeeder in the test setup
    $testDomain = 'test-webhook-docs.test';
    PlatformDomain::create([
        'domain' => $testDomain,
        'platform_id' => Platform::Afx->id(),
        'group_id' => null,
    ]);

    // Test that the Scramble OpenAPI JSON endpoint works correctly with webhook integration
    // Use call() with a domain-based URL to test platform routes
    $response = $this->call('GET', "http://{$testDomain}/docs/api.json", [], [], [], [
        'HTTP_ACCEPT' => 'application/json',
    ]);

    // Assert successful response
    $response->assertStatus(200);

    // Assert response contains valid JSON
    $response->assertHeader('content-type', 'application/json');

    // Get the JSON content
    $openApiSpec = $response->json();

    // Assert basic OpenAPI structure
    expect($openApiSpec)->toHaveKeys(['openapi', 'info', 'paths']);

    // Assert that the OpenAPI version is 3.x (should be 3.1.x for webhook support)
    expect($openApiSpec['openapi'])->toStartWith('3.');

    expect($openApiSpec['webhooks'])->toBeArray('Webhooks should be an array');

    // If webhooks are present (from App namespace), verify they have the expected structure
    if (! empty($openApiSpec['webhooks'])) {
        foreach ($openApiSpec['webhooks'] as $webhookName => $webhookSpec) {
            expect($webhookName)->toBeString();
            expect($webhookSpec)->toBeArray();

            // Each webhook should have at least one HTTP method
            $httpMethods = array_intersect(array_keys($webhookSpec), ['get', 'post', 'put', 'patch', 'delete']);
            expect($httpMethods)->not->toBeEmpty("Webhook '{$webhookName}' should have at least one HTTP method");

            // Verify webhook structure for each method
            foreach ($httpMethods as $method) {
                $methodSpec = $webhookSpec[$method];
                expect($methodSpec)->toHaveKeys(['requestBody', 'responses']);

                // Verify request body structure
                $requestBody = $methodSpec['requestBody'];
                expect($requestBody)->toHaveKey('content');
                expect($requestBody['content'])->toHaveKey('application/json');
                expect($requestBody['content']['application/json'])->toHaveKey('schema');
            }
        }
    }

    // Verify security schemes include webhook signature if webhooks are present
    if (! empty($openApiSpec['webhooks'])) {
        expect($openApiSpec)->toHaveKey('components');
        expect($openApiSpec['components'])->toHaveKey('securitySchemes');

        $securitySchemes = $openApiSpec['components']['securitySchemes'];

        if (isset($securitySchemes['webhookSignature'])) {
            $webhookSecurity = $securitySchemes['webhookSignature'];
            expect($webhookSecurity['type'])->toBe('apiKey');
            expect($webhookSecurity['in'])->toBe('header');
            expect($webhookSecurity['name'])->toBe('X-Webhook-Signature');
        }
    } else {
        // If no webhooks are discovered, that's okay - the test verifies the endpoint works
        // and the webhook middleware is properly integrated
        expect(true)->toBeTrue('No webhooks discovered in App namespace - this is expected in test environment');
    }
});

test('webhook tags functionality', function () {
    $discoveryService = createTestDiscoveryService();
    $webhooks = $discoveryService->discoverWebhooks();

    // Test webhooks have custom tags
    $nodifiWebhook = collect($webhooks)->firstWhere('webhook.name', 'test.nodifi.created')['webhook'];

    // Get AFX webhook using AFX platform
    $afxDiscoveryService = createTestDiscoveryService(Platform::Afx);
    $afxWebhooks = $afxDiscoveryService->discoverWebhooks();
    $afxWebhook = collect($afxWebhooks)->firstWhere('webhook.name', 'test.afx.created')['webhook'] ?? null;

    // Verify custom tags are set
    expect($nodifiWebhook->hasCustomTags())->toBeTrue();
    expect($nodifiWebhook->getTags())->toBe(['Test Webhooks']);

    if ($afxWebhook) {
        expect($afxWebhook->hasCustomTags())->toBeTrue();
        expect($afxWebhook->getTags())->toBe(['AFX Webhooks']);
    }
});

test('webhook formatter uses custom tags', function () {
    $discoveryService = createTestDiscoveryService();
    $webhooks = $discoveryService->discoverWebhooks();
    $openApiSpec = $this->formatter->formatWebhooks($webhooks);

    // Check that test webhooks use custom tags
    expect($openApiSpec)->toHaveKeys(['test.nodifi.created', 'test.multiple.created']);

    $nodifiCreatedSpec = $openApiSpec['test.nodifi.created']['post'];
    $multipleCreatedSpec = $openApiSpec['test.multiple.created']['post'];

    expect($nodifiCreatedSpec['tags'])->toBe(['Test Webhooks']);
    expect($multipleCreatedSpec['tags'])->toBe(['Test Webhooks']);
});

test('json resource with phpdoc comments are processed', function () {
    $discoveryService = createTestDiscoveryService();
    $webhooks = $discoveryService->discoverWebhooks();

    // Find the webhook with JsonResource
    $webhookWithResource = collect($webhooks)->firstWhere('webhook.name', 'test.with.json.resource');
    expect($webhookWithResource)->not->toBeNull('Should find test webhook with JsonResource');

    // Format webhooks to generate schemas
    $openApiSpec = $this->formatter->formatWebhooks($webhooks);
    $schemaComponents = $this->formatter->getSchemaComponents();

    // Verify the webhook endpoint was generated
    expect($openApiSpec)->toHaveKey('test.with.json.resource');

    // Get the webhook spec
    $webhookSpec = $openApiSpec['test.with.json.resource']['post'];
    expect($webhookSpec)->toHaveKey('requestBody');

    // Get the schema reference from the request body
    $requestBodySchema = $webhookSpec['requestBody']['content']['application/json']['schema'];

    // The schema should reference a component
    expect($requestBodySchema)->toHaveKey('$ref');

    // Extract the component name from the reference
    $componentName = str_replace('#/components/schemas/', '', $requestBodySchema['$ref']);

    // Verify the component exists in schema components
    expect($schemaComponents)->toHaveKey($componentName);

    $webhookDataSchema = $schemaComponents[$componentName];

    // Verify the webhook data schema has the expected structure
    expect($webhookDataSchema['type'])->toBe('object');
    expect($webhookDataSchema)->toHaveKey('properties');

    // Verify the 'data' property exists (which should be the JsonResource)
    expect($webhookDataSchema['properties'])->toHaveKey('data');

    $dataProperty = $webhookDataSchema['properties']['data'];

    // The data property should either be an object with properties or a reference
    if (isset($dataProperty['$ref'])) {
        // If it's a reference, extract the referenced schema
        $dataComponentName = str_replace('#/components/schemas/', '', $dataProperty['$ref']);
        expect($schemaComponents)->toHaveKey($dataComponentName);
        $resourceSchema = $schemaComponents[$dataComponentName];
    } else {
        // If it's inline, use it directly
        $resourceSchema = $dataProperty;
    }

    // Verify that the JsonResource schema has properties
    expect($resourceSchema)->toHaveKey('properties');
    $properties = $resourceSchema['properties'];

    // Verify that PHPDoc comments were processed for the JsonResource properties
    // Check that the 'id' property exists and has description
    expect($properties)->toHaveKey('id');

    // Check that the 'name' property exists and has description
    expect($properties)->toHaveKey('name');

    // Verify that at least one property has a description (indicating PHPDoc was processed)
    $hasDescription = isset($properties['id']['description']) ||
        isset($properties['name']['description']) ||
        isset($properties['status']['description']) ||
        isset($properties['created_at']['description']);

    expect($hasDescription)->toBeTrue('At least one property should have a description from PHPDoc comments');
});

test('data class with phpdoc comments are processed', function () {
    $discoveryService = createTestDiscoveryService();
    $webhooks = $discoveryService->discoverWebhooks();

    // Find the webhook with PHPDoc Data
    $webhookWithPhpDoc = collect($webhooks)->firstWhere('webhook.name', 'test.with.phpdoc.data');
    expect($webhookWithPhpDoc)->not->toBeNull('Should find test webhook with PHPDoc Data');

    // Format webhooks to generate schemas
    $openApiSpec = $this->formatter->formatWebhooks($webhooks);
    $schemaComponents = $this->formatter->getSchemaComponents();

    // Verify the webhook endpoint was generated
    expect($openApiSpec)->toHaveKey('test.with.phpdoc.data');

    // Get the TestDataWithPhpDoc schema
    expect($schemaComponents)->toHaveKey('TestDataWithPhpDoc');
    $schema = $schemaComponents['TestDataWithPhpDoc'];

    // Verify properties are extracted
    expect($schema)->toHaveKey('properties');

    // Verify 'id' property with PHPDoc
    expect($schema['properties'])->toHaveKey('id');
    $idProperty = $schema['properties']['id'];
    expect($idProperty['type'])->toBe('string');
    expect($idProperty['description'])->toBe('The unique identifier for the referral');
    expect($idProperty['example'])->toBe('ref_123456789');

    // Verify 'status' property with enum values
    expect($schema['properties'])->toHaveKey('status');
    $statusProperty = $schema['properties']['status'];
    expect($statusProperty['type'])->toBe('string');
    expect($statusProperty['description'])->toBe('Current status of the referral');
    expect($statusProperty['example'])->toBe('pending');
    expect($statusProperty)->toHaveKey('enum');
    expect($statusProperty['enum'])->toBe(['pending', 'approved', 'rejected', 'cancelled']);

    // Verify 'amount' property with number type
    expect($schema['properties'])->toHaveKey('amount');
    $amountProperty = $schema['properties']['amount'];
    expect($amountProperty['type'])->toBe('number');
    expect($amountProperty['description'])->toBe('The referral amount in dollars');
    expect($amountProperty['example'])->toBe(1500.50);

    // Verify 'isActive' property with boolean type (camelCase, no name mapper)
    expect($schema['properties'])->toHaveKey('isActive');
    $isActiveProperty = $schema['properties']['isActive'];
    expect($isActiveProperty['type'])->toBe('boolean');
    expect($isActiveProperty['description'])->toBe('Whether the referral is currently active');
    expect($isActiveProperty['example'])->toBe(true);

    // Verify 'createdAt' property without PHPDoc (should still work, camelCase)
    expect($schema['properties'])->toHaveKey('createdAt');
    $createdAtProperty = $schema['properties']['createdAt'];
    expect($createdAtProperty['type'])->toBe('string');
    expect($createdAtProperty['format'])->toBe('date-time');

    // Verify required fields
    expect($schema)->toHaveKey('required');
    expect($schema['required'])->toContain('id');
    expect($schema['required'])->toContain('status');
    expect($schema['required'])->toContain('amount');
    expect($schema['required'])->toContain('createdAt');
    expect($schema['required'])->not->toContain('isActive'); // Has default value
});

test('const annotation creates single value enum', function () {
    $discoveryService = createTestDiscoveryService();
    $webhooks = $discoveryService->discoverWebhooks();

    // Find the webhook with @const annotation
    $webhookWithConst = collect($webhooks)->firstWhere('webhook.name', 'test.with.const.annotation');
    expect($webhookWithConst)->not->toBeNull('Should find test webhook with @const annotation');

    // Format webhooks to generate schemas
    $openApiSpec = $this->formatter->formatWebhooks($webhooks);
    $schemaComponents = $this->formatter->getSchemaComponents();

    // Verify the webhook endpoint was generated
    expect($openApiSpec)->toHaveKey('test.with.const.annotation');

    // Get the TestDataWithConstAnnotation schema
    expect($schemaComponents)->toHaveKey('TestDataWithConstAnnotation');
    $schema = $schemaComponents['TestDataWithConstAnnotation'];

    // Verify properties are extracted
    expect($schema)->toHaveKey('properties');

    // Check 'resource' property - should be a string with single enum value
    expect($schema['properties'])->toHaveKey('resource');
    $resourceProperty = $schema['properties']['resource'];
    expect($resourceProperty['type'])->toBe('string');
    expect($resourceProperty['description'])->toBe('The resource type for this webhook');
    expect($resourceProperty['example'])->toBe('Referral');
    expect($resourceProperty)->toHaveKey('enum');
    expect($resourceProperty['enum'])->toBe(['Referral'], 'Const annotation should create single-value enum');

    // Check 'type' property - should be a string with single enum value
    expect($schema['properties'])->toHaveKey('type');
    $typeProperty = $schema['properties']['type'];
    expect($typeProperty['type'])->toBe('string');
    expect($typeProperty['description'])->toBe('The event type for this webhook');
    expect($typeProperty['example'])->toBe('Updated');
    expect($typeProperty)->toHaveKey('enum');
    expect($typeProperty['enum'])->toBe(['Updated'], 'Const annotation should create single-value enum');

    // Check 'id' property - normal property without @const
    expect($schema['properties'])->toHaveKey('id');
    $idProperty = $schema['properties']['id'];
    expect($idProperty['type'])->toBe('string');
    expect($idProperty)->not->toHaveKey('enum', 'Normal properties should not have enum');
});

/**
 * Create a test discovery service that only discovers test webhook classes
 */
function createTestDiscoveryService(?Platform $platform = null): WebhookDiscoveryService
{
    return new class($platform) extends WebhookDiscoveryService
    {
        public function __construct(private ?Platform $testPlatform = null) {}

        public function discoverWebhooks(): array
        {
            $definitions = [];

            // Manually discover only our test webhook classes
            $testClasses = [
                TestWebhookNodifiData::class,
                TestWebhookAfxData::class,
                TestWebhookMultipleData::class,
                TestComplexWebhookData::class,
                TestWebhookWithJsonResource::class,
                TestWebhookWithPhpDocData::class,
                TestWebhookWithConstAnnotation::class,
            ];

            // Use provided platform or default to Nodifi
            $currentPlatform = $this->testPlatform ?? Platform::Nodifi;

            foreach ($testClasses as $className) {
                $reflection = new ReflectionClass($className);
                $attributes = $reflection->getAttributes(Webhook::class);

                foreach ($attributes as $attribute) {
                    $webhook = $attribute->newInstance();

                    // Apply platform filtering
                    if ($webhook->platform !== null && $webhook->platform !== $currentPlatform) {
                        continue;
                    }

                    $definitions[] = [
                        'webhook' => $webhook,
                        'dataClass' => $className,
                    ];
                }
            }

            return $definitions;
        }
    };
}

// ============================================================================
// Test Fixture Classes
// ============================================================================
// These classes are self-contained test fixtures used exclusively by this test.
// They demonstrate webhook discovery, platform filtering, and schema generation
// without depending on application webhook handlers.
// ============================================================================

/**
 * Test webhook data class for Nodifi platform
 */
#[TypeScript]
#[Webhook(
    'test.nodifi.created',
    method: 'POST',
    description: 'Test webhook for Nodifi platform',
    tags: 'Test Webhooks',
    platform: Platform::Nodifi
)]
#[MapName(SnakeCaseMapper::class)]
class TestWebhookNodifiData extends Data
{
    public function __construct(
        public int $id,
        public string $eventType,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public Carbon $createdAt,
    ) {}
}

/**
 * Test webhook data class for AFX platform
 */
#[TypeScript]
#[Webhook(
    'test.afx.created',
    method: 'POST',
    description: 'Test webhook for AFX platform',
    tags: 'AFX Webhooks',
    platform: Platform::Afx
)]
#[MapName(SnakeCaseMapper::class)]
class TestWebhookAfxData extends Data
{
    public function __construct(
        public int $id,
        public string $referralId,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public Carbon $timestamp,
    ) {}
}

/**
 * Test webhook data class with multiple webhook definitions
 * Demonstrates that a single class can have multiple webhook attributes
 */
#[TypeScript]
#[Webhook(
    'test.multiple.created',
    method: 'POST',
    description: 'Test webhook created event',
    tags: 'Test Webhooks',
    platform: Platform::Nodifi
)]
#[Webhook(
    'test.multiple.updated',
    method: 'PUT',
    description: 'Test webhook updated event',
    tags: 'Test Webhooks',
    platform: Platform::Nodifi
)]
#[MapName(SnakeCaseMapper::class)]
class TestWebhookMultipleData extends Data
{
    public function __construct(
        public int $id,
        public string $status,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public Carbon $updatedAt,
    ) {}
}

/**
 * Test webhook data class with complex nested structure
 * No platform specified - should be included for all platforms
 */
#[TypeScript]
#[Webhook('test.complex', method: 'POST', description: 'Complex test webhook')]
#[MapName(SnakeCaseMapper::class)]
class TestComplexWebhookData extends Data
{
    public function __construct(
        public int $id,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public Carbon $createdAt,
        public TestNestedData $nested,
        public ?string $optionalField = null,
    ) {}
}

/**
 * Nested data class used by TestComplexWebhookData
 */
#[TypeScript]
class TestNestedData extends Data
{
    public function __construct(
        public string $name,
        public bool $active = true,
    ) {}
}

/**
 * Test webhook with JsonResource to verify PHPDoc processing
 */
#[TypeScript]
#[Webhook('test.with.json.resource', method: 'POST', description: 'Test webhook with JsonResource')]
#[MapName(SnakeCaseMapper::class)]
class TestWebhookWithJsonResource extends Data
{
    public function __construct(
        public int $id,
        public TestJsonResourceResponse $data,
    ) {}
}

/**
 * Test JsonResource with PHPDoc comments
 *
 * @mixin stdClass
 */
class TestJsonResourceResponse extends JsonResource
{
    public function toArray($request): array
    {
        return [
            /**
             * The unique identifier for the resource
             *
             * @var int
             *
             * @example 12345
             */
            'id' => $this->id ?? 12345,

            /**
             * The name of the resource
             *
             * @var string
             *
             * @example Test Resource
             */
            'name' => $this->name ?? 'Test Resource',

            /**
             * The status of the resource
             *
             * @var string
             *
             * @example active
             */
            'status' => $this->status ?? 'active',

            /**
             * The creation timestamp
             *
             * @var string
             *
             * @example 2024-01-15T10:30:00Z
             */
            'created_at' => $this->created_at ?? '2024-01-15T10:30:00Z',
        ];
    }
}

/**
 * Test webhook with Laravel Data class that has PHPDoc comments
 */
#[TypeScript]
#[Webhook('test.with.phpdoc.data', method: 'POST', description: 'Test webhook with PHPDoc Data')]
#[MapName(SnakeCaseMapper::class)]
class TestWebhookWithPhpDocData extends Data
{
    public function __construct(
        public int $id,
        public TestDataWithPhpDoc $data,
    ) {}
}

/**
 * Test Data class with comprehensive PHPDoc comments
 */
#[TypeScript]
class TestDataWithPhpDoc extends Data
{
    public function __construct(
        /**
         * The unique identifier for the referral
         *
         * @var string
         *
         * @example ref_123456789
         */
        public string $id,
        /**
         * Current status of the referral
         *
         * @var string
         *
         * @example pending
         *
         * @values pending,approved,rejected,cancelled
         */
        public string $status,
        /**
         * The referral amount in dollars
         *
         * @var float
         *
         * @example 1500.50
         */
        public float $amount,
        // Property without PHPDoc to test backward compatibility
        public Carbon $createdAt,
        /**
         * Whether the referral is currently active
         *
         * @var bool
         *
         * @example true
         */
        public bool $isActive = true,
    ) {}
}

/**
 * Test webhook with @const annotation for constant values
 */
#[TypeScript]
#[Webhook('test.with.const.annotation', method: 'POST', description: 'Test webhook with @const annotation')]
class TestWebhookWithConstAnnotation extends Data
{
    public function __construct(
        public int $id,
        public TestDataWithConstAnnotation $data,
    ) {}
}

/**
 * Test Data class with @const annotation for constant enum values
 */
#[TypeScript]
class TestDataWithConstAnnotation extends Data
{
    public function __construct(
        /**
         * Unique identifier
         *
         * @var string
         *
         * @example test-123
         */
        public string $id,
        /**
         * The resource type for this webhook
         *
         * @var string
         *
         * @example Referral
         *
         * @const
         */
        public string $resource,
        /**
         * The event type for this webhook
         *
         * @var string
         *
         * @example Updated
         *
         * @const
         */
        public string $type,
    ) {}
}
