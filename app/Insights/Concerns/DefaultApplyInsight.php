<?php

declare(strict_types=1);

namespace App\Insights\Concerns;

use App\Models\Application\Insight;

trait DefaultApplyInsight
{
    public function apply(Insight $insight): void {}
}
