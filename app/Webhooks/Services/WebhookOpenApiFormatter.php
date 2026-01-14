<?php

declare(strict_types=1);

namespace App\Webhooks\Services;

use App\Attributes\Webhook;

/**
 * Service for formatting webhook definitions into OpenAPI 3.1 specification format.
 *
 * This service converts Laravel Data classes with webhook attributes into
 * valid OpenAPI 3.1 webhook entries with proper JSON schema generation and
 * reusable schema components.
 */
class WebhookOpenApiFormatter
{
    /**
     * @var array<string, array> Cache of generated schema components
     */
    private array $schemaComponents = [];

    public function __construct(
        private readonly WebhookSchemaExtractor $schemaExtractor,
    ) {}

    /**
     * Format webhook definitions into OpenAPI 3.1 webhooks section
     *
     * @param  array  $webhookDefinitions  Array of webhook definitions from WebhookDiscoveryService
     * @return array OpenAPI 3.1 webhooks section
     */
    public function formatWebhooks(array $webhookDefinitions): array
    {
        if (empty($webhookDefinitions)) {
            return [];
        }

        $webhooks = [];
        $this->schemaComponents = []; // Reset schema components

        foreach ($webhookDefinitions as $definition) {
            /** @var Webhook $webhook */
            $webhook = $definition['webhook'];

            /** @var class-string $dataClass */
            $dataClass = $definition['dataClass'];

            // Extract and cache all referenced schemas
            $this->extractAndCacheSchemas($dataClass);

            $webhookSpec = $this->formatWebhook($webhook, $dataClass);
            $webhooks[$webhook->name] = $webhookSpec;
        }

        return $webhooks;
    }

    /**
     * Get all generated schema components
     *
     * @return array<string, array> Schema components for OpenAPI components section
     */
    public function getSchemaComponents(): array
    {
        return $this->schemaComponents;
    }

    /**
     * Add webhook security schemes if needed
     */
    public function generateWebhookSecuritySchemes(array $webhookDefinitions): array
    {
        if (empty($webhookDefinitions)) {
            return [];
        }

        // Add common webhook security schemes
        return [
            'webhookSignature' => [
                'type' => 'apiKey',
                'in' => 'header',
                'name' => 'X-Webhook-Signature',
                'description' => 'HMAC256 signature computed from the webhook payload. This signature is used to verify the authenticity and integrity of the webhook request.',
            ],
        ];
    }

    /**
     * Extract and cache schemas for a data class and all its dependencies
     */
    /**
     * @param  class-string  $dataClass
     */
    private function extractAndCacheSchemas(string $dataClass): void
    {
        $allSchemas = $this->schemaExtractor->extractAllReferencedSchemas($dataClass);

        foreach ($allSchemas as $schemaName => $schema) {
            $this->schemaComponents[$schemaName] = $schema;
        }
    }

    /**
     * Format a single webhook definition into OpenAPI 3.1 format
     */
    private function formatWebhook(Webhook $webhook, string $dataClass): array
    {
        $method = strtolower($webhook->getNormalizedMethod());

        return [
            $method => [
                'summary' => $webhook->getSummary(),
                'description' => $webhook->getDescriptionWithDisclaimer(),
                'requestBody' => $this->generateRequestBody($webhook, $dataClass),
                'responses' => $this->generateWebhookResponses(),
                'tags' => $webhook->getTags(),
                'security' => [
                    [
                        'webhookSignature' => [],
                    ],
                ],
            ],
        ];
    }

    /**
     * Generate the request body for a webhook
     */
    private function generateRequestBody(Webhook $webhook, string $dataClass): array
    {
        // Use schema reference instead of inline schema
        $schemaName = $this->schemaExtractor->getSchemaName($dataClass);

        return [
            'required' => true,
            'content' => [
                $webhook->contentType => [
                    'schema' => [
                        '$ref' => '#/components/schemas/'.$schemaName,
                    ],
                ],
            ],
        ];
    }

    /**
     * Generate standard webhook responses
     */
    private function generateWebhookResponses(): array
    {
        return [
            '200' => [
                'description' => 'Webhook received successfully',
            ],
            '400' => [
                'description' => 'Bad request - invalid webhook payload',
            ],
            '401' => [
                'description' => 'Unauthorized - invalid webhook signature',
            ],
            '500' => [
                'description' => 'Internal server error',
            ],
        ];
    }
}
