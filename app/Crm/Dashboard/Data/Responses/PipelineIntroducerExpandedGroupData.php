<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data\Responses;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PipelineIntroducerExpandedGroupData extends Data
{
    public function __construct(
        public readonly ?string $introducerId,
        public readonly ?string $introducerName,
        public readonly int $totalRecords,
        public readonly Money $totalOriginationFee,
        public readonly Money $totalLenderRebate,
        public readonly Money $totalBrokerage,
        public readonly Money $totalCommission,
        public readonly Money $totalNaf,
        /** @var array<\App\Crm\Dashboard\Data\Responses\PipelineIntroducerExpandedDealData> */
        public readonly array $deals,
    ) {}
}
