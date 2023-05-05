<?php

namespace App\Data\GlassGuide\Client;

use Spatie\LaravelData\Data;

class ModelData extends Data
{
    public function __construct(
        public string $code,
        public string $name
    ) {
    }
}
