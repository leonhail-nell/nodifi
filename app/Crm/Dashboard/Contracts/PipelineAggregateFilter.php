<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Contracts;

use Illuminate\Database\Query\Builder;

interface PipelineAggregateFilter
{
    public function apply(bool $lastMonth, Builder $query): Builder;
}
