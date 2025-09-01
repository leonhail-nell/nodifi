<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Data\Data;
use App\Insights\Enums\InsightType;

abstract class InsightTypeData extends Data
{
    public function __construct(
        public InsightType $type,
    ) {}
}
