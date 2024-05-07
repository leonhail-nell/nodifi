<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Calculators\FinancialScorecard\Data\Annualisation\BalanceSheet;
use App\Calculators\FinancialScorecard\Data\Annualisation\Variations;
use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AnnualisationCommentary extends Data
{
    public function __construct(
        public ?Variations $variations = null,
        public ?BalanceSheet $balanceSheet = null,
    ) {
    }
}
