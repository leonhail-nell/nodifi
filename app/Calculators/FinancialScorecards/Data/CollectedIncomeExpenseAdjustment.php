<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\LiteralTypeScriptType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CollectedIncomeExpenseAdjustment extends Data
{
    public function __construct(
        public string $id,
        #[DataCollectionOf(CollectedIncomeExpenseAdjustmentPeriod::class)]
        public DataCollection $periods,
        #[LiteralTypeScriptType('string')]
        public ?string $description = '',
    ) {
        $this->description ??= '';
    }
}
