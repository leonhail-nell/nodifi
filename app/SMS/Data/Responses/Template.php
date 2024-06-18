<?php

declare(strict_types=1);

namespace App\SMS\Data\Responses;

use App\Data\Data;

class Template extends Data
{
    public function __construct(
        public string $name,
        public string $text,
    ) {
    }
}
