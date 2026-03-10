<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\DataCollection;

class Profitability extends Data
{
    public string $year;

    public float $grossProfitMarginPercentage;

    public float $netProfitMarginPercentage;

    public ?float $revenueGrowth;

    public ?float $returnOnAssets;

    public ?float $returnOnEquity;

    public ?Money $ebitda;

    public function __construct(
        public ?Period $period1,
        public Period $period2,
    ) {
        $this->year = $period2->year;
        $this->grossProfitMarginPercentage = $this->grossProfitMarginPercentage();
        $this->netProfitMarginPercentage = $this->netProfitMarginPercentage();
        $this->revenueGrowth = $this->revenueGrowth();
        $this->returnOnAssets = $this->returnOnAssets();
        $this->returnOnEquity = $this->returnOnEquity();
        $this->ebitda = $period2->ebitda;
    }

    /**
     * @return DataCollection<self>
     */
    public static function fromPeriods(Period ...$periods): DataCollection
    {
        // we need to prepend null here to ensure the previousPeriod is null for the first iteration
        return self::collect(collect($periods)->sortBy('year')->prepend(null)->sliding(2)->map(fn ($periods) => new self(
            period1: $periods->first(),
            period2: $periods->last()
        )), DataCollection::class);
    }

    public function grossProfitMarginPercentage(): float
    {
        if ($this->period2->operatingRevenue->isZero()) {
            return 100.0;
        }

        return $this->period2->grossMargin->toRational()
            ->dividedBy($this->period2->operatingRevenue)
            ->multipliedBy(100)
            ->toMoney()
            ->toFloat();
    }

    private function netProfitMarginPercentage(): float
    {
        if ($this->period2->operatingRevenue->isZero()) {
            return 100.0;
        }

        return $this->period2->netProfitBeforeTax->toRational()
            ->dividedBy($this->period2->operatingRevenue)
            ->multipliedBy(100)
            ->toMoney()
            ->toFloat();
    }

    private function revenueGrowth(): ?float
    {
        if (is_null($this->period1)) {
            return null;
        }

        if ($this->period1->operatingRevenue->isZero()) {
            return 100.0;
        }

        if ($this->period2->operatingRevenue->isZero()) {
            return 0;
        }

        return $this->period2->operatingRevenue
            ->minus($this->period1->operatingRevenue)
            ->toRational()
            ->dividedBy($this->period1->operatingRevenue)
            ->multipliedBy(100)
            ->toMoney()
            ->toFloat();
    }

    private function returnOnAssets(): ?float
    {
        if (is_null($this->period1)) {
            return null;
        }

        $averageAssetValue = $this->combinedAssets()->toRational()->dividedBy(2);

        if ($averageAssetValue->isZero()) {
            return 0;
        }

        return $this->period2->netProfitBeforeTax->toRational()
            ->dividedBy($this->combinedAssets()->toRational()->dividedBy(2))
            ->multipliedBy(100)
            ->toMoney()
            ->toFloat();
    }

    private function combinedAssets(): Money
    {
        return ($this->period1->balanceSheet?->totalAssets ?: Money::make(0))
            ->add($this->period2->balanceSheet?->totalAssets ?: Money::make(0));
    }

    private function returnOnEquity(): ?float
    {
        if (is_null($this->period1)) {
            return null;
        }

        $divisor = ($this->period2->balanceSheet?->netPosition ?: Money::make(0))
            ->add(($this->period1->balanceSheet?->netPosition ?: Money::make(0))
                ->toRational()
                ->dividedBy(2)
                ->toMoney()
            );

        if ($divisor->isZero()) {
            return 100.0;
        }

        return $this->period2->netProfitAfterTax->toRational()
            ->dividedBy($divisor)
            ->multipliedBy(100)
            ->toMoney()
            ->toFloat();
    }
}
