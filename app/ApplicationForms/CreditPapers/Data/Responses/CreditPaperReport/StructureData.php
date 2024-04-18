<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport;

use App\Data\Data;

class StructureData extends Data
{
    public function __construct(
        public bool $hasConsolidatedGroup,
        public bool $scorecard = false,
        public bool $annualisedDataComments = false,
        public bool $financialAnalysis = false,
        public bool $treeStructure = false,
    ) {
    }
}
