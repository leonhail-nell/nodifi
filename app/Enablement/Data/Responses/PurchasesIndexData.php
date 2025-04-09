<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PurchasesIndexData extends Data
{
    public function __construct(
        /** @var \App\Enablement\Data\Responses\SecurityIndexData[] $assets */
        public array $assets,
        /** @var \App\Enablement\Data\Responses\PolicyData[] $policies */
        public array $policies,
        public PurchasesSummaryData $summary,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            assets: $application->purchases
                ->map(SecurityIndexData::fromPurchase(...))
                ->all(),
            policies: $application->loan?->isPolicyProductType()
                ? $application->policies
                    ->map(PolicyData::fromPurchase(...))
                    ->all()
                : [],
            summary: PurchasesSummaryData::fromApplication($application),
        );
    }
}
