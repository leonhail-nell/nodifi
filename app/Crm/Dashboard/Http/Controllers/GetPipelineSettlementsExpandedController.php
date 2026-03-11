<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\PipelineSettlements;
use App\Crm\Dashboard\Data\Responses\PipelineSettlementsExpandedBrokerData;
use App\Crm\Dashboard\Data\Responses\PipelineSettlementsExpandedData;
use App\Crm\Dashboard\Data\Responses\PipelineSettlementsExpandedDealData;
use App\Crm\Dashboard\Http\Requests\GetPipelineSettlementsRequest;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;

class GetPipelineSettlementsExpandedController
{
    public function __invoke(
        GetPipelineSettlementsRequest $request,
        PipelineSettlements $pipelineSettlements,
    ): PipelineSettlementsExpandedData {
        $forUsers = $request->users()->isNotEmpty()
            ? $request->users()
            : collect([$request->authenticatedUser()]);

        $allDeals = $pipelineSettlements
            ->__invoke(
                forUsers: $forUsers,
                lastMonth: $request->boolean('lastMonth'),
            )
            ->map(PipelineSettlementsExpandedDealData::fromApplication(...));

        $brokers = $allDeals
            ->groupBy(fn (PipelineSettlementsExpandedDealData $row) => $row->brokerId ?: '')
            ->map(function (Collection $deals) {
                /** @var PipelineSettlementsExpandedDealData $first */
                $first = $deals->first();

                return new PipelineSettlementsExpandedBrokerData(
                    brokerId: $first->brokerId,
                    brokerName: $first->brokerName,
                    totalRecords: $deals->count(),
                    totalOriginationFee: $this->total($deals, fn ($row) => $row->originationFee),
                    totalLenderRebate: $this->total($deals, fn ($row) => $row->lenderRebate),
                    totalBrokerage: $this->total($deals, fn ($row) => $row->brokerage),
                    totalCommission: $this->total($deals, fn ($row) => $row->totalCommission),
                    totalNaf: $this->total($deals, fn ($row) => $row->naf),
                    deals: $deals->all(),
                );
            })
            ->values();

        return new PipelineSettlementsExpandedData(
            totalRecords: $allDeals->count(),
            totalOriginationFee: $this->total($allDeals, fn ($row) => $row->originationFee),
            totalLenderRebate: $this->total($allDeals, fn ($row) => $row->lenderRebate),
            totalBrokerage: $this->total($allDeals, fn ($row) => $row->brokerage),
            totalCommission: $this->total($allDeals, fn ($row) => $row->totalCommission),
            totalNaf: $this->total($allDeals, fn ($row) => $row->naf),
            brokers: $brokers->all(),
        );
    }

    /**
     * @param  \Illuminate\Support\Collection<\App\Crm\Dashboard\Data\Responses\PipelineSettlementsExpandedDealData>  $deals
     * @param  callable(\App\Crm\Dashboard\Data\Responses\PipelineSettlementsExpandedDealData): \App\Nodifi\Money\Money  $callback
     */
    private function total(Collection $deals, callable $callback): Money
    {
        return $deals
            ->reduce(fn (Money $carry, PipelineSettlementsExpandedDealData $row) => $carry->add($callback($row)), Money::make(0));
    }
}
