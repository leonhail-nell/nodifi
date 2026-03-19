<?php

declare(strict_types=1);

namespace App\Scramble;

use App\Models\Application\DocumentationAccessKey;
use Dedoc\Scramble\Contracts\DocumentTransformer;
use Dedoc\Scramble\OpenApiContext;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\Path;
use Dedoc\Scramble\Support\Generator\Tag;

/**
 * Filters hidden documentation endpoints based on access key permissions.
 *
 * This transformer removes operations marked with x-hidden-from-public-docs
 * unless a valid documentation access key is provided via the 'secret' query
 * parameter. Access is scoped by the allowed_groups configured for each key.
 *
 * After filtering hidden paths, orphaned tags and component schemas are also
 * removed so that the public spec does not leak information about hidden
 * endpoint categories or their request/response shapes.
 */
class ExperimentalDocsDocumentTransformer implements DocumentTransformer
{
    /**
     * Safety ceiling for BFS traversal over schema dependency graphs.
     *
     * Each iteration dequeues exactly one unique schema name, so this bounds
     * the total work to at most MAX_SCHEMA_CLEANUP_PASSES unique schemas
     * regardless of how deeply nested or circular the graph is.
     */
    private const MAX_SCHEMA_CLEANUP_PASSES = 500;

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

        // Clean up tags and component schemas that are no longer referenced
        // by any remaining path, preventing information leakage about hidden
        // endpoint categories and their data shapes.
        $this->removeOrphanedTags($document);
        $this->removeOrphanedSchemas($document);

        // Log access if valid key is found (log accessible groups, not just those in the doc)
        if ($accessKey && $accessKey->isValid()) {
            $accessibleGroupsString = implode(',', $accessKey->allowed_groups);
            $this->logAccess($accessKey, $accessibleGroupsString);
        }

        return $document;
    }

    /**
     * Remove tags that no longer have any associated operations in the
     * remaining visible paths.
     */
    private function removeOrphanedTags(OpenApi $document): void
    {
        $usedTags = collect($document->paths)
            ->flatMap(fn (Path $path) => collect($path->operations)
                ->flatMap(fn (Operation $op) => $op->tags)
            )
            ->unique()
            ->all();

        $document->tags = array_values(array_filter(
            $document->tags,
            fn (Tag $tag) => in_array($tag->name, $usedTags, true),
        ));
    }

    /**
     * Remove component schemas that are unreachable from any remaining visible path.
     *
     * Uses a breadth-first traversal starting from the set of schemas directly
     * referenced by remaining paths. Each schema's own serialised form is then
     * inspected to discover transitive dependencies, which are enqueued for the
     * same treatment. Schemas not reached by the traversal are removed.
     *
     * The visited set guarantees termination even when orphaned schemas form
     * circular references between themselves - once a node is visited it is
     * never enqueued again. The MAX_SCHEMA_CLEANUP_PASSES constant provides an
     * additional hard ceiling on total iterations as a safety net.
     */
    private function removeOrphanedSchemas(OpenApi $document): void
    {
        $components = $document->components;
        $schemaNames = array_keys($components->schemas);

        if (empty($schemaNames)) {
            return;
        }

        // Build bidirectional mappings between internal full names (used as array
        // keys in Components::$schemas) and the unique display names emitted into
        // the OpenAPI JSON (e.g. "App\Http\Requests\CreateFoo" → "CreateFoo").
        $fullToUnique = [];
        $uniqueToFull = [];

        foreach ($schemaNames as $fullName) {
            $unique = $components->uniqueSchemaName($fullName);
            $fullToUnique[$fullName] = $unique;
            $uniqueToFull[$unique] = $fullName;
        }

        // Serialise only the remaining paths (not the full document, which still
        // includes all component schemas at this point) to discover the initial
        // set of directly-referenced schema names.
        $pathsJson = (string) json_encode(
            collect($document->paths)->map(fn (Path $path) => $path->toArray())->all(),
            JSON_UNESCAPED_SLASHES,
        );

        preg_match_all('/#\/components\/schemas\/([^"]+)/', $pathsJson, $matches);

        // Seed the BFS queue with every schema name referenced directly from a path.
        $visited = [];
        $queue = [];

        foreach (array_unique($matches[1]) as $ref) {
            if (! isset($visited[$ref])) {
                $visited[$ref] = true;
                $queue[] = $ref;
            }
        }

        // BFS: for each reachable schema, inspect its own serialised form to find
        // further transitive $ref dependencies and enqueue any not yet visited.
        $passes = 0;

        while ($queue !== [] && $passes < self::MAX_SCHEMA_CLEANUP_PASSES) {
            $current = array_shift($queue);
            $passes++;

            $fullName = $uniqueToFull[$current] ?? null;

            if ($fullName === null || ! isset($components->schemas[$fullName])) {
                continue;
            }

            $schemaJson = (string) json_encode(
                $components->schemas[$fullName]->toArray(),
                JSON_UNESCAPED_SLASHES,
            );

            preg_match_all('/#\/components\/schemas\/([^"]+)/', $schemaJson, $schemaRefs);

            foreach (array_unique($schemaRefs[1]) as $ref) {
                if (! isset($visited[$ref])) {
                    $visited[$ref] = true;
                    $queue[] = $ref;
                }
            }
        }

        // Remove every schema whose unique display name was never reached by the
        // BFS traversal above.
        foreach ($schemaNames as $fullName) {
            $unique = $fullToUnique[$fullName] ?? '';

            if (! isset($visited[$unique])) {
                $components->removeSchema($fullName);
            }
        }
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
