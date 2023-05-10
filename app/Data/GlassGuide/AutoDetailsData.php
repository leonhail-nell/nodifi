<?php

declare(strict_types=1);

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
        public int $averageKilometers = 0,
        public int $averageKilometersFor = 0,
        public int $averageKilometersThen = 0,
        public int $calculatedKilometers = 0
    ) {
    }
}
