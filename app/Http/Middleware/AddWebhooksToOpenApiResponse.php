<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\Platform;
use App\Webhooks\Enums\WebhookEvent;
use App\Webhooks\Services\WebhookDiscoveryService;
use App\Webhooks\Services\WebhookOpenApiFormatter;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

/**
 * Middleware to add webhook definitions to Scramble's OpenAPI JSON response.
 *
 * This middleware intercepts requests to the OpenAPI documentation endpoint
 * and adds webhook definitions to the JSON response, ensuring compliance
 * with OpenAPI 3.1 webhook specifications.
 */
readonly class AddWebhooksToOpenApiResponse
{
    public function __construct(
        private WebhookDiscoveryService $discoveryService,
        private WebhookOpenApiFormatter $formatter,
    ) {}

    public function handle(Request $request, Closure $next): SymfonyResponse
    {
        $response = $next($request);

        // Only process JSON responses from the OpenAPI documentation endpoint
        if (! $this->shouldProcessResponse($request, $response)) {
            return $response;
        }

        try {
            return $this->addWebhooksToResponse($response);
        } catch (Exception $e) {
            Log::error('Failed to add webhooks to OpenAPI response', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $response;
        }
    }

    /**
     * Determine if the response should be processed for webhook addition.
     */
    private function shouldProcessResponse(Request $request, SymfonyResponse $response): bool
    {
        // Check if this is the OpenAPI JSON endpoint
        if (! str_ends_with($request->path(), 'docs/api.json')) {
            return false;
        }

        // Check if response is successful and contains JSON
        if ($response->getStatusCode() !== 200) {
            return false;
        }

        return true;
    }

    /**
     * Add webhook definitions to the OpenAPI JSON response.
     *
     * @return SymfonyResponse Returns the modified response with webhooks added
     */
    private function addWebhooksToResponse(SymfonyResponse $response): SymfonyResponse
    {
        $content = $response->getContent();

        if (! $content) {
            return $response;
        }

        $openApiData = json_decode($content, true);

        if (! $openApiData || ! is_array($openApiData)) {
            return $response;
        }

        // Discover webhook definitions
        $webhookDefinitions = $this->discoveryService->discoverWebhooks();

        // Format webhooks for OpenAPI 3.1
        $webhooks = $this->formatter->formatWebhooks($webhookDefinitions);
        $securitySchemes = $this->formatter->generateWebhookSecuritySchemes($webhookDefinitions);
        $schemaComponents = $this->formatter->getSchemaComponents();

        // Add webhooks to the OpenAPI document
        $openApiData['webhooks'] = $webhooks;

        // Add webhook security schemes and schema components to components
        if (! empty($securitySchemes) || ! empty($schemaComponents)) {
            if (! isset($openApiData['components'])) {
                $openApiData['components'] = [];
            }

            // Add security schemes
            if (! empty($securitySchemes)) {
                if (! isset($openApiData['components']['securitySchemes'])) {
                    $openApiData['components']['securitySchemes'] = [];
                }

                $openApiData['components']['securitySchemes'] = array_merge(
                    $openApiData['components']['securitySchemes'],
                    $securitySchemes
                );
            }

            // Add schema components
            if (! empty($schemaComponents)) {
                if (! isset($openApiData['components']['schemas'])) {
                    $openApiData['components']['schemas'] = [];
                }

                $openApiData['components']['schemas'] = array_merge(
                    $openApiData['components']['schemas'],
                    $schemaComponents
                );
            }
        }

        // Restrict webhook events per platform
        $this->restrictWebhookEventsForPlatform($openApiData);

        // Update the response content directly
        $newContent = json_encode($openApiData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        if ($newContent === false) {
            return $response;
        }

        // Modify the response content in place
        $response->setContent($newContent);

        return $response;
    }

    /**
     * Restrict the allowed webhook events based on the current platform.
     */
    private function restrictWebhookEventsForPlatform(array &$openApiData): void
    {
        $allowedEvents = match ($this->discoveryService->platform()) {
            Platform::IntroducerPortal => [WebhookEvent::ReferralUpdated->value],
            default => null,
        };

        if ($allowedEvents === null) {
            return;
        }

        // Override the WebhookEvent enum in the schema components
        foreach ($openApiData['components']['schemas'] ?? [] as $name => &$schema) {
            if ($name === 'WebhookEvent') {
                $schema['enum'] = $allowedEvents;
            }
        }
    }
}
