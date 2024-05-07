<?php

declare(strict_types=1);

namespace App\Data\Dashboard;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AppMetrics extends Data
{
    public function __construct(
        public Metric $applications,
        public Metric $settlements,
        public Metric $conversions,
    ) {
    }
}
