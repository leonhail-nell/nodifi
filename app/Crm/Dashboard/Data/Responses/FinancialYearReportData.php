<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data\Responses;

use App\Data\Charts\CategoricalData;
use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class FinancialYearReportData extends Data
{
    public function __construct(
        public readonly CategoricalData $newDeals,
        public readonly CategoricalData $settlements,
        public readonly CategoricalData $amountFinanced,
        public readonly CategoricalData $commission,
        public readonly ?CategoricalData $partnerSplit = null,
        public readonly ?CategoricalData $netCommission = null,
    ) {}
}
