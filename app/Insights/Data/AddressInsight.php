<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Data\Casts\SpatieEnumCast;
use App\Insights\Enums\CurrentPrevious;
use App\Nodifi\Enum\Values\State;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;

final class AddressInsight extends Insight
{
    public function __construct(
        public ?string $property = null,
        public ?string $unitNumber = null,
        public ?string $streetNumber = null,
        public ?string $streetName = null,
        public ?string $streetType = null,
        public ?string $suburb = null,
        #[WithCast(SpatieEnumCast::class)]
        public ?State $state = null,
        public ?string $postcode = null,
        public ?string $countryCode = null,
        public ?CurrentPrevious $type = null,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public ?CarbonInterface $firstReportedAt = null,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public ?CarbonInterface $lastReportedAt = null,
    ) {}
}
