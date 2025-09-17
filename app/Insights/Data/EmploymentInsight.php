<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Insights\Enums\CurrentPrevious;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;

final class EmploymentInsight extends Insight
{
    public function __construct(
        public ?string $name = null,
        public ?string $occupation = null,
        public ?CurrentPrevious $status = null,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public ?CarbonInterface $firstReportedAt = null,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public ?CarbonInterface $lastReportedAt = null,
    ) {}
}
