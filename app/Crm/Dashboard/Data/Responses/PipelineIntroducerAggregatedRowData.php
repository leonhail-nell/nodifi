<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data\Responses;

use App\Crm\Dashboard\Data\PipelineIntroducerAggregateResult;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PipelineIntroducerAggregatedRowData extends Data
{
    public function __construct(
        public readonly string $introducerId,
        public readonly string $introducerName,
        public readonly Money $totalCommission,
        public readonly ?Money $partnerSplits,
        public readonly ?Money $netCommission,
        public readonly int $records,
    ) {}

    public static function fromResult(PipelineIntroducerAggregateResult $result): self
    {
        return new self(
            introducerId: $result->introducerId,
            introducerName: $result->introducerName,
            totalCommission: $result->totalCommission->removeGst(),
            partnerSplits: $result->partnerSplits?->removeGst(),
            netCommission: $result->netCommission?->removeGst(),
            records: $result->records,
        );
    }
}
