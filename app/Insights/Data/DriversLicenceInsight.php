<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Data\Casts\SpatieEnumCast;
use App\Nodifi\Enum\Values\State;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;

final class DriversLicenceInsight extends Insight
{
    public function __construct(
        public ?string $number = null,
        #[WithCast(SpatieEnumCast::class)]
        public ?State $state = null,
        public ?string $cardNumber = null,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public ?CarbonInterface $dateOfExpiry = null,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public ?CarbonInterface $firstReportedAt = null,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public ?CarbonInterface $lastReportedAt = null,
    ) {}
}
