<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data\Responses;

use App\Data\Charts\CategoricalData;
use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class DealOverviewData extends Data
{
    public function __construct(
        public readonly CategoricalData $newDeals,
        public readonly CategoricalData $dealOverview,
    ) {}
}
