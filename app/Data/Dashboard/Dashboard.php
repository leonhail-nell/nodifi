<?php

declare(strict_types=1);

namespace App\Data\Dashboard;

use Spatie\LaravelData\Data;

class Dashboard extends Data
{
    public function __construct(
        public string $greeting,
        public AppMetrics $metrics,
        public PipelineMetrics $pipeline,
    ) {
    }
}
