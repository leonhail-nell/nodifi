<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Controllers;

use App\Crm\Dashboard\Actions\PipelineSettlements;
use App\Crm\Dashboard\Data\Responses\PipelineSettlementsExpandedData;
use App\Crm\Dashboard\Data\Responses\PipelineSettlementsExpandedRowData;
use App\Nodifi\Money\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class GetPipelineSettlementsExpandedController
{
    public function __invoke(
        Request $request,
        PipelineSettlements $pipelineSettlements,
    ): PipelineSettlementsExpandedData {
        $deals = $pipelineSettlements
            ->__invoke(forUsers: collect([$request->authenticatedUser()]))
            ->map(PipelineSettlementsExpandedRowData::fromApplication(...));

        return new PipelineSettlementsExpandedData(
            totalRecords: $deals->count(),
            totalOriginationFee: $this->total($deals, fn ($row) => $row->originationFee),
            totalLenderRebate: $this->total($deals, fn ($row) => $row->lenderRebate),
            totalBrokerage: $this->total($deals, fn ($row) => $row->brokerage),
            totalCommission: $this->total($deals, fn ($row) => $row->totalCommission),
            totalNaf: $this->total($deals, fn ($row) => $row->naf),
            data: $deals->all(),
        );
    }

    /**
     * @param  \Illuminate\Support\Collection<\App\Crm\Dashboard\Data\Responses\PipelineSettlementsExpandedRowData>  $deals
     * @param  callable(\App\Crm\Dashboard\Data\Responses\PipelineSettlementsExpandedRowData): \App\Nodifi\Money\Money  $callback
     */
    private function total(Collection $deals, callable $callback): Money
    {
        return $deals
            ->reduce(fn (Money $carry, PipelineSettlementsExpandedRowData $row) => $carry->add($callback($row)), Money::make(0));
    }
}
