<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Insights\Data\EmploymentInsight;
use App\Insights\Enums\InsightType;
use App\Nodifi\Enum\Values\IncomeSituation;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class EmploymentInsightData extends InsightTypeData
{
    public function __construct(
        public string $employer,
        public IncomeSituation $status,
        public CarbonInterface $firstReportedAt,
        public CarbonInterface $lastReportedAt,
    ) {
        parent::__construct(InsightType::Employment);
    }

    public static function fromEmploymentInsight(EmploymentInsight $employmentInsight): self
    {
        return new self(
            employer: $employmentInsight->employer,
            status: $employmentInsight->status,
            firstReportedAt: $employmentInsight->firstReportedAt,
            lastReportedAt: $employmentInsight->lastReportedAt,
        );
    }
}
