<?php

declare(strict_types=1);

namespace App\Concerns;

use Carbon\CarbonInterface;
use Carbon\CarbonInterval;

trait FormatsIntervals
{
    protected static function toYearsMonths(?CarbonInterval $carbonInterval): string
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
