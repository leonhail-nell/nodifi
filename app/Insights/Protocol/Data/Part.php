<?php

declare(strict_types=1);

namespace App\Insights\Protocol\Data;

use App\Insights\Protocol\Type;

abstract readonly class Part
{
    public function __construct(
        public Type $type,
    ) {}
}
