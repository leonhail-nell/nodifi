<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use Illuminate\Support\Collection;

class FeasibilityPdfData extends Data
{
    public function __construct(
        public string $id,
        public Collection $calculators,
        public bool $pageBreak = false,
    ) {}
}
