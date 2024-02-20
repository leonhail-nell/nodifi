<?php

declare(strict_types=1);

namespace App\OpenApi\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class Tag
{
    public function __construct(
        public string $name,
        public string $description = '',
    ) {
    }
}
