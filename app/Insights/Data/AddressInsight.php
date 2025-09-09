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
        public ?string $property,
        public ?string $unitNumber,
        public ?string $streetNumber,
        public ?string $streetName,
        public ?string $streetType,
        public ?string $suburb,
        #[WithCast(SpatieEnumCast::class)]
        public ?State $state,
        public ?string $postcode,
        public ?string $countryCode,
        public ?CurrentPrevious $type,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public ?CarbonInterface $firstReportedAt,
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d', type: CarbonImmutable::class)]
        public ?CarbonInterface $lastReportedAt,
    ) {}
}
