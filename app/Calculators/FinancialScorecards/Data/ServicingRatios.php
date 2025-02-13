<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class ServicingRatios extends Data
{
    public string $year;

    public float $debtToAssets;

    public float $debtToEquity;

    public float $debtToEbitda;

    public float $interestCover;

    public bool $isAnnualised;

    public function __construct(private Period $period)
    {
        $this->year = $period->year;
        $this->debtToAssets = $this->debtToAssets();
        $this->debtToEquity = $this->debtToEquity();
        $this->debtToEbitda = $this->debtToEbitda();
        $this->interestCover = $this->interestCover();
        $this->isAnnualised = $period->isAnnualised();
    }

    public static function fromPeriod(Period $period): self
    {
        return new static($period);
    }

    private function debtToAssets(): float
    {
        if ($this->period->balanceSheet?->totalAssets->isZero() || is_null($this->period->lending)) {
            return 0;
        }

        return $this->period->lending->totalExistingLending
            ->toRational()
            ->dividedBy($this->period->balanceSheet->totalAssets)
            ->toMoney()
            ->toFloat();
    }

    private function debtToEquity(): float
    {
        $divisor = $this->period->balanceSheet
            ? $this->period->balanceSheet->totalAssets->minus(
                $this->period->balanceSheet->totalLiabilities
            )
            : Money::make(0);

        if ($divisor->isZero()) {
            return 0;
        }

        return $this->period->lending->totalExistingLending->toRational()
            ->dividedBy($divisor)
            ->toMoney()
            ->toFloat();
    }

    private function debtToEbitda(): float
    {
        if ($this->period->ebitda->isZero()) {
            return 0;
        }

        if (is_null($this->period->lending)) {
            return 0;
        }

        return $this->period->lending->totalExistingLending->toRational()
            ->dividedBy($this->period->ebitda)
            ->toMoney()
            ->toFloat();
    }

    private function interestCover(): float
    {
        if ($this->period->interestPaid->isZero()) {
            return 0;
        }

        return $this->period->ebitda
            ->minus($this->period->depreciationAmount)
            ->minus(Money::make($this->period->amortisationAmount ?: 0))
            ->toRational()
            ->dividedBy($this->period->interestPaid)
            ->toMoney()
            ->toFloat();
    }
}
