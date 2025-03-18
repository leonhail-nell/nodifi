<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Engagements;

use App\MyCRM\Data;
use App\MyCRM\Enums\ClosedReason;
use App\MyCRM\Enums\DealStatus;
use Carbon\CarbonImmutable;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;

final class CommercialDealDetailsData extends Data
{
    public function __construct(
        #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
        public ?CarbonImmutable $submittedDate = null,
        #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
        public ?CarbonImmutable $decisionDate = null,
        #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
        public ?CarbonImmutable $settlementDate = null,
        public ?DealStatus $status = null,
        public ?ClosedReason $closedReason = null,
    ) {}

    public function toArray(): array
    {
        return array_filter(parent::toArray());
    }
}
