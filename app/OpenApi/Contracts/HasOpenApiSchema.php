<?php

declare(strict_types=1);

namespace App\OpenApi\Contracts;

use App\OpenApi\Values\Schema;

interface HasOpenApiSchema
{
    public static function openApiSchema(): Schema;
}
