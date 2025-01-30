<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class StructureData extends Data
{
    public function __construct(
        public bool $hasConsolidatedGroup,
        public bool $scorecard = true,
        public bool $annualisedDataComments = true,
        public bool $financialAnalysis = true,
        public bool $treeStructure = true,
        public bool $includeFormulas = true,
    ) {}
}
