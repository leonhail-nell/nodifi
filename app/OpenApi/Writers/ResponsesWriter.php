<?php

declare(strict_types=1);

namespace App\OpenApi\Writers;

use App\OpenApi\Attributes\Response;
use App\OpenApi\Concerns\InteractsWithSchemaClassStrings;
use App\OpenApi\Values\RouteMetadata;

class ResponsesWriter
{
    use InteractsWithSchemaClassStrings;

    public function __construct(
        private SchemaWriter $schemaWriter,
    ) {
    }

    public function __invoke(RouteMetadata $route): array
    {
        return $route->responses
            ->mapWithKeys(function (Response $response) {
                $spec = [
                    'description' => $response->description,
                ];

                if ($response->schema) {
                    $spec['content'] = [
                        $response->type => [
                            'schema' => $this->schemaWriter->__invoke(
                                schema: $this->getSchemaObject($response->schema),
                                withReferences: true
                            ),
                        ],
                    ];
                }

                return [$response->status => $spec];
            })
            ->toArray();
    }
}
