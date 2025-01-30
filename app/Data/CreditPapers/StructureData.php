<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class StructureData extends Data
{
    public function __construct(
        public bool $scorecard = true,
        public bool $annualisedDataComments = true,
        public bool $financialAnalysis = true,
        public bool $treeStructure = true,
        public bool $includeFormulas = true,
    ) {}
}
