<?php

declare(strict_types=1);

namespace App\Data;

class FeatureStatusData extends Data
{
    public function __construct(
        public bool $enabled,
    ) {
    }
}
