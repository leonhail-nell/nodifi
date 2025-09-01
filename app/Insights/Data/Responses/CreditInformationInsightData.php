<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Insights\Data\CreditInformationInsight;
use App\Insights\Enums\InsightType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class CreditInformationInsightData extends InsightTypeData
{
    public function __construct(
        /** @var array<\App\Insights\Data\Responses\CreditScoreData> */
        public array $scores,
    ) {
        parent::__construct(InsightType::CreditInformation);
    }

    public static function fromCreditInformationInsight(CreditInformationInsight $creditInformationInsight): self
    {
        return new self(
            scores: $creditInformationInsight
                ->scores
                ->map(CreditScoreData::fromCreditScore(...))
                ->toArray(),
        );
    }
}
