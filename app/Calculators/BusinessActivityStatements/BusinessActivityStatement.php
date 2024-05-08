<?php

declare(strict_types=1);

namespace App\Calculators\BusinessActivityStatements;

use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\BusinessActivityStatements\Data\BasCalculatorOutput;
use App\Calculators\BusinessActivityStatements\Data\FiscalQuarter;
use App\Calculators\BusinessActivityStatements\Data\QuarterlyTotals;
use App\Calculators\BusinessActivityStatements\Data\Totals;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\LaravelData\DataCollection;

class BusinessActivityStatement
{
    public function __invoke(BasCalculatorInput $input): BasCalculatorOutput
    {
        $quarterlyTotals = $this->calculateQuarterlyTotals($input->fiscalQuarters);

        return BasCalculatorOutput::from([
            'quarterlyTotals' => $quarterlyTotals,
            'totals' => $this->totals($quarterlyTotals->toCollection()),
        ]);
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Calculators\BusinessActivityStatements\Data\Totals>  $quarterlyTotals
     */
    private function totals(Collection $quarterlyTotals): Totals
    {
        return new Totals(
            totalSalesExGst: Money::make(0)->add(...$quarterlyTotals->map->totalSalesExGst),
            gstOnSales: Money::make(0)->add(...$quarterlyTotals->map->gstOnSales),
            salesIncGst: Money::make(0)->add(...$quarterlyTotals->map->salesIncGst),
            totalPurchasesExGst: Money::make(0)->add(...$quarterlyTotals->map->totalPurchasesExGst),
            gstOnPurchases: Money::make(0)->add(...$quarterlyTotals->map->gstOnPurchases),
            purchasesIncGst: Money::make(0)->add(...$quarterlyTotals->map->purchasesIncGst),
            adjustments: Money::make(0)->add(...$quarterlyTotals->map->adjustments),
            salariesAndWages: Money::make(0)->add(...$quarterlyTotals->map->salariesAndWages),
            totalExpensesExGst: Money::make(0)->add(...$quarterlyTotals->map->totalExpensesExGst),
            basProfit: Money::make(0)->add(...$quarterlyTotals->map->basProfit),
        );
    }

    /**
     * @param  \Spatie\LaravelData\DataCollection<array-key, \App\Calculators\BusinessActivityStatements\Data\FiscalQuarter>  $fiscalQuarters
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Calculators\BusinessActivityStatements\Data\QuarterlyTotals>
     */
    private function calculateQuarterlyTotals(DataCollection $fiscalQuarters): DataCollection
    {
        return $fiscalQuarters->map(function (FiscalQuarter $quarter) {
            $totalExpensesExGst = $quarter->totalPurchasesExGst->add($quarter->adjustments, $quarter->salariesAndWages);

            return new QuarterlyTotals(
                endDate: $quarter->endDate,
                totalSalesExGst: $quarter->totalSalesExGst,
                gstOnSales: $quarter->gstOnSales,
                salesIncGst: $quarter->totalSalesExGst->add($quarter->gstOnSales),
                totalPurchasesExGst: $quarter->totalPurchasesExGst,
                gstOnPurchases: $quarter->gstOnPurchases,
                purchasesIncGst: $quarter->totalPurchasesExGst->add($quarter->gstOnPurchases),
                adjustments: $quarter->adjustments,
                salariesAndWages: $quarter->salariesAndWages,
                totalExpensesExGst: $totalExpensesExGst,
                basProfit: $quarter->totalSalesExGst->minus($totalExpensesExGst),
            );
        });
    }
}
