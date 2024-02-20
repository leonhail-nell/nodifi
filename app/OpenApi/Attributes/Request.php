<?php

declare(strict_types=1);

namespace App\OpenApi\Attributes;

use App\OpenApi\Concerns\InteractsWithSchemaClassStrings;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\Exceptions\OpenApiException;
use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class Request
{
    use InteractsWithSchemaClassStrings;

    /**
     * @param  class-string|array  $schema
     */
    public function __construct(
        public string|array $schema = [],
        public string $description = '',
        public string $type = 'application/json',
        public bool $isCollection = false,
    ) {
        throw_if(
            is_string($schema) && ! is_a($schema, HasOpenApiSchema::class, true),
            OpenApiException::invalidSchemaClass(is_string($schema) ? $schema : '')
        );
    }

    public function schemas(): array
    {
        return $this->getReferencedSchemas($this->schema);
    }
}
