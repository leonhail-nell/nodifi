<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide\Concerns;

use Illuminate\Support\Facades\Date;

trait CalculatesAverageKilometers
{
    protected function calculateAverageKilometers(
        string $year,
        int $averageKilometers,
        int $averageKilometersFor,
        int $averageKilometersThen
    ): int {
        $age = Date::now()
            ->addSecond()
            ->diffInYears(Date::createFromDate($year));

        if ($age <= $averageKilometersFor) {
            return (int) round($averageKilometers * $age) * 1000;
        } else {
            return (int) round(
                ($averageKilometers * $averageKilometersFor)
                + ($averageKilometersThen * ($age - $averageKilometersFor))
            ) * 1000;
        }
    }
}
