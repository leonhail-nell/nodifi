<?php

declare(strict_types=1);

namespace App\Data\GlassGuide;

use Spatie\LaravelData\Data;

class ManufacturerData extends Data
{
    public function __construct(
        public string $code,
        public string $name
    ) {
    }
}
