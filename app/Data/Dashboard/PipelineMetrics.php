<?php

declare(strict_types=1);

namespace App\Data\Dashboard;

use Spatie\LaravelData\Data;

class PipelineMetrics extends Data
{
    public function __construct(
        public Metric $approved,
        public Metric $committed,
        public Metric $review,
        public Metric $submitted,
    ) {
    }
}
