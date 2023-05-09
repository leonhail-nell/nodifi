<?php

namespace App\Actions\GlassGuide\Concerns;

use Illuminate\Support\Facades\Date;

trait CalculatesActualKilometers
{
    protected function calculateActualKilometers(
        int $year,
        int $averageKilometers,
        int $averageKilometersFor,
        int $averageKilometersThen
    ): int {
        $age = Date::now()->year - $year;

        if ($age <= $averageKilometersFor) {
            return round($averageKilometers * $age) * 1000;
        } else {
            return round(
                ($averageKilometers * $averageKilometersFor)
                + ($averageKilometersThen * ($age - $averageKilometersFor))
            ) * 1000;
        }
    }
}
