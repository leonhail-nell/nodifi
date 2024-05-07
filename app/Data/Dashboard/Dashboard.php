<?php

declare(strict_types=1);

namespace App\Data\Dashboard;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Dashboard extends Data
{
    public function __construct(
        public string $greeting,
        public AppMetrics $metrics,
        public PipelineMetrics $pipeline,
    ) {
    }
}
