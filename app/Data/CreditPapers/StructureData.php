<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class StructureData extends Data
{
    public function __construct(
        public bool $scorecard = false,
        public bool $annualisedDataComments = false,
        public bool $financialAnalysis = false,
        public bool $treeStructure = false,
    ) {
    }
}
