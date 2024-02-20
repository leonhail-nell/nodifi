<?php

declare(strict_types=1);

namespace App\OpenApi\Writers;

use Illuminate\Support\Collection;

class OpenApiWriter
{
    private const OPENAPI_VERSION = '3.0.3';

    private const UNTAGGED_OPERATIONS_TAG = 'Ungrouped Endpoints';

    private const DOCS_VERSION = '0.0.0';

    public function __construct(
        private OperationsWriter $operationsWriter,
        private SchemasWriter $schemasWriter,
        private TagsWriter $tagsWriter,
    ) {
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\OpenApi\Values\RouteMetadata>  $routes
     */
    public function __invoke(
        string $title,
        string $description,
        string $server,
        array $auth,
        Collection $routes,
    ): array {
        return [
            'openapi' => self::OPENAPI_VERSION,
            'info' => [
                'title' => $title,
                'description' => $description,
                'version' => self::DOCS_VERSION,
            ],
            'servers' => [
                [
                    'url' => $server,
                ],
            ],
            'paths' => $this->operationsWriter->__invoke($routes, self::UNTAGGED_OPERATIONS_TAG),
            'components' => [
                'schemas' => $this->schemasWriter->__invoke($routes),
                'securitySchemes' => $auth,
            ],
            'tags' => $this->tagsWriter->__invoke($routes),
            'security' => collect($auth)
                ->map(fn ($security, $name) => [
                    $name => [],
                ])
                ->values()
                ->toArray(),
        ];
    }
}
