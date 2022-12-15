<?php

namespace App\Models\Concerns;

use Carbon\Carbon;
use Illuminate\Support\Facades\Date;

trait CalculatesAge
{
    protected function diffDates(?Carbon $start = null, ?Carbon $end = null, bool $isMonths = false): int
    {
        $start ??= Date::now();
        $end ??= Date::now();

        // Calculate the remaining number of months
        if ($isMonths) {
            return $end->diffInMonths($start) % 12;
        }

        return $end->diffInYears($start);
    }
}
