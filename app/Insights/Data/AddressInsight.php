<?php

declare(strict_types=1);

namespace App\Insights\Data;

use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;

final class AddressInsight extends Insight
{
    public function __construct(
        public string $address,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public CarbonImmutable $firstReportedAt,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public CarbonImmutable $lastReportedAt,
    ) {}
}
