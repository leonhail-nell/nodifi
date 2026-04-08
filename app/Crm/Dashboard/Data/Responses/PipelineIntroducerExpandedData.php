<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data\Responses;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PipelineIntroducerExpandedData extends Data
{
    public function __construct(
        public readonly int $totalRecords,
        public readonly Money $totalOriginationFee,
        public readonly Money $totalLenderRebate,
        public readonly Money $totalBrokerage,
        public readonly Money $totalCommission,
        public readonly Money $totalNaf,
        /** @var array<\App\Crm\Dashboard\Data\Responses\PipelineIntroducerExpandedGroupData> */
        public readonly array $introducers,
    ) {}

    public static function fromExpandedDealData(Collection $deals): self
    {
        $introducers = $deals
            ->groupBy(fn (PipelineIntroducerExpandedDealData $row) => $row->introducerId ?: '')
            ->map(function (Collection $deals) {
                /** @var PipelineIntroducerExpandedDealData $first */
                $first = $deals->first();

                return new PipelineIntroducerExpandedGroupData(
                    introducerId: $first->introducerId,
                    introducerName: $first->introducerName,
                    totalRecords: $deals->count(),
                    totalOriginationFee: self::total($deals, fn ($row) => $row->originationFee),
                    totalLenderRebate: self::total($deals, fn ($row) => $row->lenderRebate),
                    totalBrokerage: self::total($deals, fn ($row) => $row->brokerage),
                    totalCommission: self::total($deals, fn ($row) => $row->totalCommission),
                    totalNaf: self::total($deals, fn ($row) => $row->naf),
                    deals: $deals->all(),
                );
            })
            ->values();

        return new self(
            totalRecords: $deals->count(),
            totalOriginationFee: self::total($deals, fn ($row) => $row->originationFee),
            totalLenderRebate: self::total($deals, fn ($row) => $row->lenderRebate),
            totalBrokerage: self::total($deals, fn ($row) => $row->brokerage),
            totalCommission: self::total($deals, fn ($row) => $row->totalCommission),
            totalNaf: self::total($deals, fn ($row) => $row->naf),
            introducers: $introducers->all(),
        );
    }

    /**
     * @param  \Illuminate\Support\Collection<\App\Crm\Dashboard\Data\Responses\PipelineIntroducerExpandedDealData>  $deals
     * @param  callable(\App\Crm\Dashboard\Data\Responses\PipelineIntroducerExpandedDealData): \App\Nodifi\Money\Money  $callback
     */
    private static function total(Collection $deals, callable $callback): Money
    {
        return $deals
            ->reduce(fn (Money $carry, PipelineIntroducerExpandedDealData $row) => $carry->add($callback($row)), Money::make(0));
    }
}
