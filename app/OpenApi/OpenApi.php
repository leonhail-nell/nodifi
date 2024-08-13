<?php

declare(strict_types=1);

namespace App\OpenApi;

use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Values\Schema;

class OpenApi
{
    /**
     * @param  Closure(\App\OpenApi\Builders\PropertiesBuilder $builder): void  $callback
     */
    public static function schema(string $name, callable $callback): Schema
    {
        $builder = new PropertiesBuilder();

        $callback($builder);

        return new Schema(
            name: $name,
            properties: collect($builder->properties())
        );
    }
}
