<?php

declare(strict_types=1);

namespace App\Insights\Data;

final class DriversLicenseInsight extends Insight
{
    public function __construct(
        public string $number,
    ) {}
}
