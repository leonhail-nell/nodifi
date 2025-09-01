<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Insights\Data\DriversLicenseInsight;
use App\Insights\Enums\InsightType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class DriversLicenseInsightData extends InsightTypeData
{
    public function __construct(
        public string $number,
    ) {
        parent::__construct(InsightType::DriversLicense);
    }

    public static function fromDriversLicenseInsight(DriversLicenseInsight $driversLicenseInsight): self
    {
        return new self(
            number: $driversLicenseInsight->number,
        );
    }
}
