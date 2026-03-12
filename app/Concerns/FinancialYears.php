<?php

declare(strict_types=1);

namespace App\Concerns;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

trait FinancialYears
{
    protected static function startOfFinancialYear(CarbonInterface $date): CarbonInterface
    {
        return $date->month > Carbon::JULY
            ? $date->month(Carbon::JULY)->startOfMonth()
            : $date->subYear()->month(Carbon::JULY)->startOfMonth();
    }

    protected static function endOfFinancialYear(CarbonInterface $date): CarbonInterface
    {
        return $date->month > Carbon::JULY
            ? $date->addYear()->month(Carbon::JUNE)->endOfMonth()
            : $date->month(Carbon::JUNE)->endOfMonth();
    }
}
