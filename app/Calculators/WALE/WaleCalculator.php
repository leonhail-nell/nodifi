<?php

declare(strict_types=1);

namespace App\Calculators\WALE;

use App\Calculators\WALE\Data\Input;
use App\Calculators\WALE\Data\Lease;
use App\Calculators\WALE\Data\LeaseTotal;
use App\Calculators\WALE\Data\Output;
use App\Calculators\WALE\Data\WaleTotal;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

class WaleCalculator
{
    public function __invoke(Input $input): Output
    {
        $totalSquareMetres = BigDecimal::of(
            collect($input->leases->toCollection())->sum->lettableArea
        );
        $totalRentCost = Money::make(0)
            ->add(...collect($input->leases->toCollection())->map(fn ($l) => new Money($l->annualRent)));

        return new Output(
            leaseTotals: $input->leases->map(
                fn (Lease $lease) => LeaseTotal::from($lease, $totalSquareMetres, $totalRentCost)
            ),
            waleTotal: new WaleTotal(
                totalYearsByIncome: $this->waleOfIncome($totalRentCost, ...$input->leases)->toFloat(),
                totalYearsByArea: $this->waleOfArea($totalSquareMetres, ...$input->leases)->toFloat(),
            )
        );
    }

    private function waleOfArea(BigDecimal $totalSquareMetres, Lease ...$lease): BigDecimal
    {
        if ($totalSquareMetres->isZero()) {
            return $totalSquareMetres;
        }

        return collect($lease)
            ->map(fn (Lease $lease) => BigDecimal::of($lease->lettableArea ?: 0)
                ->dividedBy($totalSquareMetres, 2, RoundingMode::HALF_UP)
                ->multipliedBy($lease->remainingTerm ?: 0)
            )
            ->reduce(
                fn (BigDecimal $carry, BigDecimal $item) => $carry->plus($item),
                BigDecimal::zero()
            )
            ->toScale(2, RoundingMode::HALF_UP);
    }

    private function waleOfIncome(Money $totalRentCost, Lease ...$lease): Money
    {
        if ($totalRentCost->isZero()) {
            return $totalRentCost;
        }

        return Money::make(0)->add(
            ...collect($lease)->map(
                fn (Lease $lease) => (new Money($lease->annualRent))
                    ->dividedBy($totalRentCost->getAmount())
                    ->multipliedBy($lease->remainingTerm ?: 0)
            )
        );
    }
}
