<?php

declare(strict_types=1);

namespace App\Data\GlassGuide;

use Spatie\LaravelData\Data;

class KilometersAdjustmentData extends Data
{
    public function __construct(
        public int $adjustmentAmount,
        public int $adjustedActual
    ) {
    }
}
