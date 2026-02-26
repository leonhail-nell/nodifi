<?php

declare(strict_types=1);

namespace App\Autograb\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ValuationPredictionData extends Data
{
    public function __construct(
        public string $id,
        #[MapInputName('vehicle_id')]
        public string $vehicleId,
        public int $kms,
        public float $price,
        public float $score,
        #[MapInputName('retail_price')]
        public float $retailPrice,
        #[MapInputName('trade_price')]
        public float $tradePrice,
        public ?float $adjustment,
        public ?float $rrp,
    ) {}
}
