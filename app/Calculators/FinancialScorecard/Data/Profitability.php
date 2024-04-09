<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\DataCollection;

class Profitability extends Data
{
    public string $year;

    public ?float $grossProfitMarginPercentage;

    public ?float $netProfitMarginPercentage;

    public ?float $revenueGrowth;

    public ?float $returnOnAssets;

    public ?float $returnOnEquity;

    public function __construct(
        public ?Period $previousPeriod,
        public Period $period,
    ) {
        $this->year = $period->year;
        $this->grossProfitMarginPercentage = $this->grossProfitMarginPercentage();
        $this->netProfitMarginPercentage = $this->netProfitMarginPercentage();
        $this->revenueGrowth = $this->revenueGrowth();
        $this->returnOnAssets = $this->returnOnAssets();
        $this->returnOnEquity = $this->returnOnEquity();
    }

    private function netProfitMarginPercentage(): float
    {
        return $this->period->netProfitBeforeTax->toRational()
            ->dividedBy($this->period->operatingRevenue)
            ->multipliedBy(100)
            ->toMoney()
            ->toFloat();
    }

    public function grossProfitMarginPercentage(): float
    {
        return $this->period->grossMargin->toRational()
            ->dividedBy($this->period->operatingRevenue)
            ->multipliedBy(100)
            ->toMoney()
            ->toFloat();
    }

    private function revenueGrowth(): float
    {
        if (is_null($this->previousPeriod)) {
            return 0;
        }

        return $this->period->operatingRevenue
            ->minus($this->previousPeriod->operatingRevenue)
            ->toRational()
            ->dividedBy($this->previousPeriod->operatingRevenue)
            ->multipliedBy(100)
            ->toMoney()
            ->toFloat();
    }

    private function returnOnAssets(): float
    {
        if (is_null($this->previousPeriod)) {
            return 0;
        }

        return $this->period->netProfitBeforeTax->toRational()
            ->dividedBy($this->combinedAssets()->toRational()->dividedBy(2))
            ->multipliedBy(100)
            ->toMoney()
            ->toFloat();
    }

    private function combinedAssets(): Money
    {
        return $this->previousPeriod->balanceSheet->totalAssets
            ->add($this->period->balanceSheet->totalAssets);
    }

    private function returnOnEquity(): float
    {
        if (is_null($this->previousPeriod)) {
            return 0;
        }

        return $this->period->netProfitAfterTax->toRational()
            ->dividedBy(
                $this->period->balanceSheet->netPosition
                    ->add($this->previousPeriod->balanceSheet->netPosition->toRational()->dividedBy(2)->toMoney())
            )
            ->multipliedBy(100)
            ->toMoney()
            ->toFloat();
    }

    /**
     * @return DataCollection<self>
     */
    public static function fromPeriods(Period ...$periods): DataCollection
    {
        // we need to prepend null here to ensure the previousPeriod is null for the first iteration
        return self::collection(collect($periods)->prepend(null)->sliding(2)->map(fn ($periods) => new self(
            previousPeriod: $periods->first(),
            period: $periods->last()
        )));
    }
}
