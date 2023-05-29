<?php

declare(strict_types=1);

namespace App\Data\Dashboard;

use Spatie\LaravelData\Data;

class AppMetrics extends Data
{
    public function __construct(
        public Metric $applications,
        public Metric $settlements,
        public Metric $conversions,
    ) {
    }
}
