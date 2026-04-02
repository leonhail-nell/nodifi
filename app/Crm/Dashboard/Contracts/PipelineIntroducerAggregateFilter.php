<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Contracts;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;

interface PipelineIntroducerAggregateFilter
{
    public function applyToAfxGroups(bool $lastMonth, EloquentBuilder $query): EloquentBuilder;

    public function applyToPrivateIntroducers(bool $lastMonth, QueryBuilder $query): QueryBuilder;
}
