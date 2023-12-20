<?php

declare(strict_types=1);

namespace App\OpenApi\Exceptions;

use RuntimeException;

class OpenApiException extends RuntimeException
{
    public const INVALID_SCHEMA_CLASS = 1;

    public const ENUM_IS_NOT_BACKED = 2;

    public const UNSUPPORTED_TYPE = 3;

    /**
     * @param  class-string  $class
     */
    public static function invalidSchemaClass(string $class): self
    {
        return new static(
            sprintf('OpenAPI schema can only be generated for classes that implement `HasOpenApiSchema`. Class %s does not implement `HasOpenApiSchema`.', $class),
            self::INVALID_SCHEMA_CLASS
        );
    }

    /**
     * @param  class-string  $class
     */
    public static function enumIsNotBacked(string $class): self
    {
        return new static(
            sprintf('OpenAPI schema can only be generated for backed enums. Enum %s is not backed.', $class),
            self::ENUM_IS_NOT_BACKED
        );
    }

    public static function unsupportedTypeInSchema(string $name): self
    {
        return new static(
            sprintf('OpenAPI schema encountered an unsupported type when generating schema for property %s.', $name),
            self::UNSUPPORTED_TYPE
        );
    }
}
