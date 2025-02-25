<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class SectionData extends Data
{
    public function __construct(
        public bool $enabled = true,
        public bool $expanded = true,
        public bool $pageBreak = true,
    ) {}
}
