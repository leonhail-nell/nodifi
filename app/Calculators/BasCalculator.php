<?php

declare(strict_types=1);

namespace App\Calculators;

use App\Calculators\Data\Bas\BasCalculatorInput;
use App\Calculators\Data\Bas\BasCalculatorOutput;
use App\Calculators\Data\Bas\FiscalQuarter;
use App\Calculators\Data\Bas\QuarterlyTotals;
use App\Calculators\Data\Bas\Totals;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\LaravelData\DataCollection;

class BasCalculator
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
     * @param  \Illuminate\Support\Collection<array-key, \App\Calculators\Data\Bas\QuarterlyTotals>  $quarterlyTotals
     */
    private function totals(Collection $quarterlyTotals): Totals
    {
        return new Totals(
            totalSales : Money::make(0)->add(...$quarterlyTotals->map->totalSales),
            gstOnSales : Money::make(0)->add(...$quarterlyTotals->map->gstOnSales),
            salesNetOfGst : Money::make(0)->add(...$quarterlyTotals->map->salesNetOfGst),
            gstOnPurchases : Money::make(0)->add(...$quarterlyTotals->map->gstOnPurchases),
            totalPurchases : Money::make(0)->add(...$quarterlyTotals->map->totalPurchases),
            purchasesNetOfGst : Money::make(0)->add(...$quarterlyTotals->map->purchasesNetOfGst),
            totalExpensesNetOfGst : Money::make(0)->add(...$quarterlyTotals->map->totalExpensesNetOfGst),
            adjustments : Money::make(0)->add(...$quarterlyTotals->map->adjustments),
            salariesAndWages : Money::make(0)->add(...$quarterlyTotals->map->salariesAndWages),
            basProfit : Money::make(0)->add(...$quarterlyTotals->map->basProfit),
        );
    }

    /**
     * @param  \Spatie\LaravelData\DataCollection<array-key, \App\Calculators\Data\Bas\FiscalQuarter>  $fiscalQuarters
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Calculators\Data\Bas\QuarterlyTotals>
     */
    private function calculateQuarterlyTotals(DataCollection $fiscalQuarters): DataCollection
    {
        return $fiscalQuarters->map(function (FiscalQuarter $quarter) {
            $netSales = $this->netFromTotal($quarter->totalSales, $quarter->totalSalesIncludesGst);
            $netPurchases = $this->netFromTotal($quarter->totalPurchases, $quarter->totalPurchasesIncludesGst);
            $totalExpensesNetOfGst = $netPurchases->add($quarter->adjustments, $quarter->salariesAndWages);

            return new QuarterlyTotals(
                endDate: $quarter->endDate,
                totalSales: $quarter->totalSales,
                gstOnSales: $this->gstFromTotal($quarter->totalSales, $quarter->totalSalesIncludesGst),
                salesNetOfGst: $netSales,
                totalPurchases: $quarter->totalPurchases,
                gstOnPurchases: $this->gstFromTotal($quarter->totalPurchases, $quarter->totalPurchasesIncludesGst),
                purchasesNetOfGst: $netPurchases,
                adjustments: $quarter->adjustments,
                salariesAndWages: $quarter->salariesAndWages,
                totalExpensesNetOfGst: $totalExpensesNetOfGst,
                basProfit: $netSales->minus($totalExpensesNetOfGst)
            );
        });
    }

    private function gstFromTotal(Money $total, bool $totalIncludesGst): Money
    {
        if ($total->isZero()) {
            return Money::make(0);
        }

        return ($totalIncludesGst)
            ? $total->dividedBy(11)
            : $total->dividedBy(10);
    }

    private function netFromTotal(Money $total, bool $totalIncludesGst): Money
    {
        if ($total->isZero()) {
            return Money::make(0);
        }

        return ($totalIncludesGst)
            ? $total->dividedBy(11)->multipliedBy(10)
            : $total;
    }
}
