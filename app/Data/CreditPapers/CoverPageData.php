<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class CoverPageData extends Data
{
    public function __construct(
        public string $colour = '',
        public string $title = '',
        public string $subtitle = '',
    ) {}
}
