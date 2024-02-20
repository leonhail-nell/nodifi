<?php

declare(strict_types=1);

namespace App\OpenApi\Attributes;

use App\OpenApi\Concerns\InteractsWithSchemaClassStrings;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\Exceptions\OpenApiException;
use Attribute;
use Illuminate\Http\Response as HttpResponse;

#[Attribute(Attribute::TARGET_METHOD)]
class Response
{
    use InteractsWithSchemaClassStrings;

    /**
     * @param  class-string|array  $schema
     */
    public function __construct(
        public string|array $schema = [],
        public int $status = HttpResponse::HTTP_OK,
        public string $description = '',
        public string $type = 'application/json',
        public bool $isCollection = false,
        public bool $isPaginated = false,
    ) {
        throw_if(
            is_string($schema) && ! is_a($schema, HasOpenApiSchema::class, true),
            OpenApiException::invalidSchemaClass(is_string($schema) ? $schema : '')
        );

        if ($isPaginated) {
            $this->convertToPaginatedResponse();
        }
    }

    public function schemas(): array
    {
        return $this->getReferencedSchemas($this->schema);
    }

    private function convertToPaginatedResponse()
    {
        $this->schema = [
            'data' => [$this->schema],
            'meta' => [
                'current_page' => 1,
                'first_page_url' => '',
                'from' => 1,
                'last_page' => 1,
                'last_page_url' => '',
                'next_page_url' => '',
                'path' => '',
                'per_page' => 10,
                'prev_page_url' => '',
                'to' => 1,
                'total' => 1,
            ],
            'links' => [
                [
                    'url' => '',
                    'label' => '',
                    'active' => true,
                ],
            ],
        ];
    }
}
