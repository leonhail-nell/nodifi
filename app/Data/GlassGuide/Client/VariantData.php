<?php

namespace App\Data\GlassGuide\Client;

use Spatie\LaravelData\Data;

class VariantData extends Data
{
    public function __construct(
        public string $name
    ) {
    }
}
