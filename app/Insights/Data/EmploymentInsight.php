<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Data\Casts\SpatieEnumCast;
use App\Nodifi\Enum\Values\IncomeSituation;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;

final class EmploymentInsight extends Insight
{
    public function __construct(
        public string $employer,
        #[WithCast(SpatieEnumCast::class)]
        public IncomeSituation $status,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public CarbonImmutable $firstReportedAt,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public CarbonImmutable $lastReportedAt,
    ) {}
}
