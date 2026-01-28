<?php

declare(strict_types=1);

namespace App\Scramble;

use App\Models\Application\DocumentationAccessKey;
use Dedoc\Scramble\Contracts\DocumentTransformer;
use Dedoc\Scramble\OpenApiContext;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\Operation;

/**
 * Filters hidden documentation endpoints based on access key permissions.
 *
 * This transformer removes operations marked with x-hidden-from-public-docs
 * unless a valid documentation access key is provided via the 'secret' query
 * parameter. Access is scoped by the allowed_groups configured for each key.
 */
class ExperimentalDocsDocumentTransformer implements DocumentTransformer
{
    private static array $loggedKeys = [];

    /**
     * Reset logged keys (useful for testing).
     */
    public static function resetLoggedKeys(): void
    {
        self::$loggedKeys = [];
    }

    public function handle(OpenApi $document, OpenApiContext $context): void
    {
        $this->transform($document);
    }

    /**
     * Transform the OpenAPI document by filtering hidden operations.
     */
    public function transform(OpenApi $document): OpenApi
    {
        // Get secret from request query parameter (cached per request using once())
        $secret = $this->getSecret();

        // Resolve access key if secret is provided
        $accessKey = $this->resolveAccessKey($secret);

        // Filter paths based on access permissions
        $paths = $document->paths ?? [];
        $filteredPaths = [];

        foreach ($paths as $path) {
            $pathInfo = $this->shouldRemovePath($path, $accessKey);

            if ($pathInfo['remove'] === false) {
                $filteredPaths[] = $path;
            }
        }

        $document->paths = $filteredPaths;

        // Log access if valid key is found (log accessible groups, not just those in the doc)
        if ($accessKey && $accessKey->isValid()) {
            $accessibleGroupsString = implode(',', $accessKey->allowed_groups);
            $this->logAccess($accessKey, $accessibleGroupsString);
        }

        return $document;
    }

    /**
     * Get the secret from the request query parameter (cached per request).
     */
    private function getSecret(): ?string
    {
        return once(fn () => request()->string('secret')->value() ?: null);
    }

    /**
     * Resolve a documentation access key from the database.
     */
    private function resolveAccessKey(?string $secret): ?DocumentationAccessKey
    {
        if (blank($secret)) {
            return null;
        }

        return DocumentationAccessKey::firstWhere('key', $secret);
    }

    /**
     * Determine if a path should be removed from the documentation.
     *
     * @return array{remove: bool, group: string|null}
     */
    private function shouldRemovePath($path, ?DocumentationAccessKey $accessKey): array
    {
        // Check all operations in the path
        foreach ($path->operations ?? [] as $operation) {
            if (! $operation instanceof Operation) {
                continue;
            }

            // Get extension properties (without 'x-' prefix)
            $isHidden = $operation->getExtensionProperty('hidden-from-public-docs') ?? false;
            $hiddenGroup = $operation->getExtensionProperty('hidden-group');

            // If operation is hidden
            if ($isHidden) {
                // If no valid access key, remove the path
                if (! $accessKey || ! $accessKey->isValid()) {
                    return ['remove' => true, 'group' => null];
                }

                // If access key doesn't allow this group, remove the path
                if ($hiddenGroup && ! $accessKey->canAccessGroup($hiddenGroup)) {
                    return ['remove' => true, 'group' => null];
                }

                // Path is not removed and group was accessed
                return ['remove' => false, 'group' => $hiddenGroup];
            }
        }

        return ['remove' => false, 'group' => null];
    }

    /**
     * Log access to the documentation (only once per request).
     */
    private function logAccess(DocumentationAccessKey $accessKey, string $accessibleGroups): void
    {
        if (! isset(self::$loggedKeys[$accessKey->id])) {
            $accessKey->logAccess($accessibleGroups);

            self::$loggedKeys[$accessKey->id] = true;
        }
    }
}
