<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data\Responses;

use App\Crm\Dashboard\Data\PipelineAggregateResult;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PipelineAggregatedRowData extends Data
{
    public function __construct(
        public string $brokerId,
        public string $brokerName,
        public readonly Money $originationFee,
        public readonly Money $lenderRebate,
        public readonly Money $brokerage,
        public readonly Money $totalCommission,
        public readonly int $records,
    ) {}

    public static function fromResult(PipelineAggregateResult $result): self
    {
        return new self(
            brokerId: $result->brokerId,
            brokerName: $result->brokerName,
            originationFee: $result->originationFee->removeGst(),
            lenderRebate: $result->lenderRebate->removeGst(),
            brokerage: $result->brokerage->removeGst(),
            totalCommission: $result->totalCommission->removeGst(),
            records: $result->records,
        );
    }
}
