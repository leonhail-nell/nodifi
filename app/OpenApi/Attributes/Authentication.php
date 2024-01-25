<?php

declare(strict_types=1);

namespace App\OpenApi\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class Authentication
{
    /**
     * @param  string[]  $scopes
     */
    public function __construct(
        public string $name = 'OAuth2',
        public array $scopes = [],
    ) {
    }
}
