<?php

declare(strict_types=1);

namespace App\Leads\Data;

use App\Data\Data;

class UtmData extends Data
{
    public function __construct(
        public ?string $content = null,
        public ?string $medium = null,
        public ?string $source = null,
        public ?string $campaign = null,
        public ?string $term = null,
    ) {}
}
