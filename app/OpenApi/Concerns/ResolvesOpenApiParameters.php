<?php

declare(strict_types=1);

namespace App\OpenApi\Concerns;

use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Enums\PropertyType;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;

trait ResolvesOpenApiParameters
{
    public static $propertyType = PropertyType::Query;

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            fn (PropertiesBuilder $builder) => $builder->resolve(static::class)
        );
    }
}
