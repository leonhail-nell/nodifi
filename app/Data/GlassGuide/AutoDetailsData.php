<?php

namespace App\Data\GlassGuide;

use App\Nodifi\Money\Money;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;

class AutoDetailsData extends Data
{
    public function __construct(
        public string $nvic,
        public string $model,
        public string $name,
        public Money $rrp,
        public string $year,
        public Money $tradeLow,
        public Money $trade,
        public Money $retail,
        public string $classCode,
        public string $className,
        public CarbonImmutable $releaseDate,
        public int $averageKilometers,
        public int $averageKilometersFor,
        public int $averageKilometersThen,
        public int $actualKilometers = 0
    ) {
    }
}
