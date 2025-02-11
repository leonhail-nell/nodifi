<?php

namespace App\Models\Concerns;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

trait CalculatesAge
{
    public function diffDatesAsMonths(
        ?CarbonInterface $start = null,
        ?CarbonInterface $end = null,
    ): int {
        return $this->diffDates($start, $end, true, true);
    }

    public function diffDatesAsRemainingMonths(
        ?CarbonInterface $start = null,
        ?CarbonInterface $end = null,
    ): int {
        return $this->diffDates($start, $end, true);
    }

    protected function diffDates(
        ?CarbonInterface $start = null,
        ?CarbonInterface $end = null,
        bool $isMonths = false,
        bool $overall = false,
    ): int {
        $start ??= Date::now();
        $end ??= Date::now();

        // Calculate the remaining number of months
        if ($isMonths) {
            return $overall
                ? (int) $end->diffInMonths($start, absolute: true)
                : (int) $end->diffInMonths($start, absolute: true) % 12;
        }

        return (int) $end->diffInYears($start, absolute: true);
    }
}
