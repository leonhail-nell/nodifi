<?php

declare(strict_types=1);

namespace App\Data\GlassGuide\Concerns;

use Illuminate\Support\Facades\Date;

trait CalculatesAverageKilometers
{
    protected function calculateAverageKilometers(
        string $year,
        int $averageKilometers,
        int $averageKilometersFor,
        int $averageKilometersThen,
    ): int {
        $age = (int) Date::now()
            ->addSecond()
            ->diffInYears(Date::createFromDate($year), absolute: true);

        if ($age <= $averageKilometersFor) {
            return (int) round($averageKilometers * $age) * 1000;
        }

        return (int) round(
            ($averageKilometers * $averageKilometersFor)
            + ($averageKilometersThen * ($age - $averageKilometersFor))
        ) * 1000;
    }
}
