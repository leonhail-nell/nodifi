<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\DataCollection;

class CashFlow extends Data
{
    public string $year;

    public Money $cashReceivedFromCustomers;

    public Money $cashPaidToSuppliers;

    public Money $grossCashMargin;

    public Money $netCashProfit;

    public Money $differenceBetweenEbitdaoAndProfit;

    public function __construct(
        public ?Period $period1,
        public Period $period2,
    ) {
        $this->year = $period2->year;
        $this->cashReceivedFromCustomers = $this->cashReceivedFromCustomers();
        $this->cashPaidToSuppliers = $this->cashPaidToSuppliers();
        $this->grossCashMargin = $this->grossCashMargin();
        $this->netCashProfit = $this->netCashProfit();
        $this->differenceBetweenEbitdaoAndProfit = $this->differenceBetweenEbitdaoAndProfit();
    }

    /**
     * @return DataCollection<self>
     */
    public static function fromPeriods(Period ...$periods): DataCollection
    {
        return self::collection(collect($periods)->prepend(null)->sliding(2)->map(fn ($periods) => new self(
            period1: $periods->first(),
            period2: $periods->last()
        )));
    }

    public function cashReceivedFromCustomers(): Money
    {
        if (! $this->period1) {
            return Money::make(0);
        }

        return $this->period2->operatingRevenue
            ->add($this->period1->balanceSheet?->accountsReceivable ?: Money::make(0))
            ->minus($this->period2->balanceSheet?->accountsReceivable ?: Money::make(0));
    }

    public function cashPaidToSuppliers(): Money
    {
        if (! $this->period1) {
            return Money::make(0);
        }

        return $this->period2->costOfGoodsSold
            ->add($this->period1->balanceSheet?->accountsPayable ?: Money::make(0))
            ->minus($this->period2->balanceSheet?->accountsPayable ?: Money::make(0))
            ->add($this->period2->balanceSheet?->inventory ?: Money::make(0))
            ->minus($this->period1->balanceSheet?->inventory ?: Money::make(0));
    }

    public function grossCashMargin(): Money
    {
        if (! $this->period1) {
            return Money::make(0);
        }

        return $this->cashReceivedFromCustomers
            ->minus($this->cashPaidToSuppliers);
    }

    public function netCashProfit(): Money
    {
        if (! $this->period1) {
            return Money::make(0);
        }

        return $this->grossCashMargin->minus($this->period2->operatingExpenses);
    }

    private function differenceBetweenEbitdaoAndProfit(): Money
    {
        if (! $this->period1) {
            return Money::make(0);
        }

        return $this->netCashProfit->minus($this->period2->ebitdao);
    }
}
