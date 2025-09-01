<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Insights\Data\AddressInsight;
use App\Insights\Enums\InsightType;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class AddressInsightData extends InsightTypeData
{
    public function __construct(
        public string $address,
        public CarbonInterface $firstReportedAt,
        public CarbonInterface $lastReportedAt,
    ) {
        parent::__construct(InsightType::Address);
    }

    public static function fromAddressInsight(AddressInsight $addressInsight): self
    {
        return new self(
            address: $addressInsight->address,
            firstReportedAt: $addressInsight->firstReportedAt,
            lastReportedAt: $addressInsight->lastReportedAt,
        );
    }
}
