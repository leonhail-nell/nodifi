<?php

declare(strict_types=1);

namespace App\Traits;

use Carbon\CarbonInterface;
use Carbon\CarbonInterval;

trait YearsMonthsDuration
{
    protected static function durationToYearsMonths(?CarbonInterval $carbonInterval): string
    {
        $carbonInterval ??= CarbonInterval::years(0);

        return $carbonInterval->forHumans([
            'parts' => 2,
            'join' => ', ',
            'minimumUnit' => 'month',
            'options' => CarbonInterface::ROUND,
        ]);
    }
}
