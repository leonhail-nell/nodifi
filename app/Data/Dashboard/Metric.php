<?php

declare(strict_types=1);

namespace App\Data\Dashboard;

use Spatie\LaravelData\Data;

class Metric extends Data
{
    public function __construct(
        public Interval $interval,
        public string $label,
    ) {
    }
}
