<?php

declare(strict_types=1);

namespace App\Calculators\WALE\Data;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Output extends Data
{
    public function __construct(
        #[DataCollectionOf(LeaseTotal::class)]
        public DataCollection $leaseTotals,
        public WaleTotal $waleTotal,
    ) {
    }
}
