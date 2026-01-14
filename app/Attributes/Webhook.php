<?php

declare(strict_types=1);

namespace App\Attributes;

use App\Enums\Platform;
use Attribute;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Marks a Laravel Data class as a webhook payload definition for OpenAPI documentation generation.
 *
 * This attribute can be applied to Laravel Data classes to automatically generate
 * OpenAPI 3.1 webhook definitions in the API documentation.
 *
 * @example
 * ```php
 * #[Webhook('user.created', method: 'POST', description: 'Fired when a new user is created', tags: 'Users')]
 * #[Webhook('referral.created', method: 'POST', description: 'Fired when a new referral is created', tags: ['Referrals', 'Events'])]
 * class UserCreatedWebhookData extends Data
 * {
 *     public function __construct(
 *         public int $user_id,
 *         public string $email,
 *         public Carbon $created_at,
 *     ) {}
 * }
 * ```
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
class Webhook
{
    /**
     * Valid HTTP methods for webhooks
     */
    private const VALID_METHODS = ['POST', 'PUT'];

    /**
     * Experimental disclaimer appended to all webhook descriptions
     */
    private const DISCLAIMER = 'Webhooks are currently experimental. Payloads may change without notice.';

    /**
     * Description with experimental disclaimer appended
     */
    public string $descriptionWithDisclaimer {
        get {
            $baseDescription = $this->description ?? $this->getSummary();

            return $baseDescription."\n\n".self::DISCLAIMER;
        }
    }

    public function __construct(
        public readonly string $name,
        public readonly string $method = 'POST',
        public readonly ?string $description = null,
        public readonly string $contentType = 'application/json',
        public readonly string|array|null $tags = null,
        public readonly ?Platform $platform = null,
    ) {
        $this->ensureValidWebhook();
    }

    /**
     * Get the normalized HTTP method (uppercase)
     */
    public function getNormalizedMethod(): string
    {
        return strtoupper($this->method);
    }

    /**
     * Check if this webhook has a description
     */
    public function hasDescription(): bool
    {
        return ! empty($this->description);
    }

    /**
     * Get a summary for the webhook (uses description or generates from name)
     */
    public function getSummary(): string
    {
        return $this->description ?: 'Webhook: '.str_replace(['.', '_', '-'], ' ', $this->name);
    }

    /**
     * Get the full description with alpha disclaimer appended
     *
     * @deprecated Use the descriptionWithDisclaimer property instead
     */
    public function getDescriptionWithDisclaimer(): string
    {
        return $this->descriptionWithDisclaimer;
    }

    /**
     * Get the normalized tags array for OpenAPI
     *
     * @return array<string>
     */
    public function getTags(): array
    {
        if ($this->tags === null) {
            return ['Webhooks'];
        }

        return Arr::wrap($this->tags);
    }

    /**
     * Check if this webhook has custom tags
     */
    public function hasCustomTags(): bool
    {
        return $this->tags !== null;
    }

    /**
     * Convert to array representation for OpenAPI generation
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'method' => $this->getNormalizedMethod(),
            'description' => $this->description,
            'contentType' => $this->contentType,
            'summary' => $this->getSummary(),
            'tags' => $this->getTags(),
        ];
    }

    /**
     * Validate webhook configuration
     *
     * @throws ValidationException
     */
    private function ensureValidWebhook(): void
    {
        $validator = Validator::make([
            'name' => $this->name,
            'method' => strtoupper($this->method),
            'tags' => $this->tags,
        ], [
            'name' => ['required', 'string', 'regex:/^[a-zA-Z0-9._-]+$/'],
            'method' => ['required', Rule::in(self::VALID_METHODS)],
            'tags' => ['nullable'],
        ], [
            'name.required' => 'Webhook name cannot be empty',
            'name.regex' => 'Webhook name must contain only alphanumeric characters, dots, underscores, and hyphens',
            'method.in' => 'Invalid HTTP method ":input". Valid methods are: '.implode(', ', self::VALID_METHODS),
        ]);

        // Add conditional validation for tags based on type
        $validator->sometimes('tags', 'filled', function ($input) {
            return is_string($input->tags);
        });

        $validator->sometimes('tags', ['array', 'min:1'], function ($input) {
            return is_array($input->tags);
        });

        $validator->sometimes('tags.*', 'filled', function ($input) {
            return is_array($input->tags);
        });

        // Custom error messages for tags
        $validator->setCustomMessages([
            'tags.filled' => 'Tag cannot be empty',
            'tags.min' => 'Tags array cannot be empty',
            'tags.*.filled' => 'Tag cannot be empty',
        ]);

        $validator->validate();
    }
}
