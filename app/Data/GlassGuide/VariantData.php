<?php

namespace App\Data\GlassGuide;

use Spatie\LaravelData\Data;

class VariantData extends Data
{
    public function __construct(
        public string $name
    ) {
    }
}
