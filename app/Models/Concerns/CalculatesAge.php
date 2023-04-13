<?php

namespace App\Models\Concerns;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

trait CalculatesAge
{
    protected function diffDates(
        ?CarbonInterface $start = null,
        ?CarbonInterface $end = null,
        bool $isMonths = false,
    ): int {
        $start ??= Date::now();
        $end ??= Date::now();

        // Calculate the remaining number of months
        if ($isMonths) {
            return $end->diffInMonths($start) % 12;
        }

        return $end->diffInYears($start);
    }
}
