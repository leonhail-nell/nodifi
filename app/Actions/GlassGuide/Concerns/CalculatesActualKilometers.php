<?php

namespace App\Actions\GlassGuide\Concerns;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

trait CalculatesActualKilometers
{
    protected function calculateActualKilometers(
        CarbonInterface $releaseDate,
        int $averageKilometers,
        int $averageKilometersFor,
        int $averageKilometersThen
    ): int {
        $age = $releaseDate->diffInYears(Date::now());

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
