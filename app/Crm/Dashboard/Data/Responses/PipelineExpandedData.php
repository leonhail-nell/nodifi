<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data\Responses;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PipelineExpandedData extends Data
{
    public function __construct(
        public readonly int $totalRecords,
        public readonly Money $totalOriginationFee,
        public readonly Money $totalLenderRebate,
        public readonly Money $totalBrokerage,
        public readonly Money $totalCommission,
        public readonly Money $totalNaf,
        /** @var array<\App\Crm\Dashboard\Data\Responses\PipelineExpandedBrokerData> $brokers */
        public readonly array $brokers,
    ) {}

    public static function fromExpandedDealData(Collection $deals): self
    {
        $brokers = $deals
            ->groupBy(fn (PipelineExpandedDealData $row) => $row->brokerId ?: '')
            ->map(function (Collection $deals) {
                /** @var PipelineExpandedDealData $first */
                $first = $deals->first();

                return new PipelineExpandedBrokerData(
                    brokerId: $first->brokerId,
                    brokerName: $first->brokerName,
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
            brokers: $brokers->all(),
        );
    }

    /**
     * @param  \Illuminate\Support\Collection<\App\Crm\Dashboard\Data\Responses\PipelineExpandedDealData>  $deals
     * @param  callable(\App\Crm\Dashboard\Data\Responses\PipelineExpandedDealData): \App\Nodifi\Money\Money  $callback
     */
    private static function total(Collection $deals, callable $callback): Money
    {
        return $deals
            ->reduce(fn (Money $carry, PipelineExpandedDealData $row) => $carry->add($callback($row)), Money::make(0));
    }
}
