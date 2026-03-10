<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CashFlow extends Data
{
    public string $year;

    public ?Money $cashReceivedFromCustomers;

    public ?Money $cashPaidToSuppliers;

    public ?Money $grossCashMargin;

    public ?Money $netCashProfit;

    public ?Money $differenceBetweenEbitdaAndProfit;

    public function __construct(
        public ?Period $period1,
        public Period $period2,
    ) {
        $this->year = $period2->year;
        $this->cashReceivedFromCustomers = $this->cashReceivedFromCustomers();
        $this->cashPaidToSuppliers = $this->cashPaidToSuppliers();
        $this->grossCashMargin = $this->grossCashMargin();
        $this->netCashProfit = $this->netCashProfit();
        $this->differenceBetweenEbitdaAndProfit = $this->netCashProfit?->minus($period2->ebitda) ?: null;
    }

    /**
     * @return DataCollection<self>
     */
    public static function fromPeriods(Period ...$periods): DataCollection
    {
        return self::collect(collect($periods)->sortBy('year')->prepend(null)->sliding(2)->map(fn ($periods) => new self(
            period1: $periods->first(),
            period2: $periods->last()
        )), DataCollection::class);
    }

    public function cashReceivedFromCustomers(): ?Money
    {
        if (! $this->period1) {
            return null;
        }

        return $this->period2->operatingRevenue
            ->add($this->period1->balanceSheet?->accountsReceivable ?: Money::make(0))
            ->minus($this->period2->balanceSheet?->accountsReceivable ?: Money::make(0));
    }

    public function cashPaidToSuppliers(): ?Money
    {
        if (! $this->period1) {
            return null;
        }

        return $this->period2->costOfGoodsSold
            ->add($this->period1->balanceSheet?->accountsPayable ?: Money::make(0))
            ->minus($this->period2->balanceSheet?->accountsPayable ?: Money::make(0))
            ->add($this->period2->balanceSheet?->inventory ?: Money::make(0))
            ->minus($this->period1->balanceSheet?->inventory ?: Money::make(0));
    }

    public function grossCashMargin(): ?Money
    {
        if (! $this->period1) {
            return null;
        }

        return $this->cashReceivedFromCustomers
            ->minus($this->cashPaidToSuppliers);
    }

    public function netCashProfit(): ?Money
    {
        if (! $this->period1) {
            return null;
        }

        return $this->grossCashMargin->minus($this->period2->operatingExpenses);
    }
}
