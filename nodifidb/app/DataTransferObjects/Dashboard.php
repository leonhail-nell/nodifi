<?php

namespace App\DataTransferObjects;

use App\Nodifi\Concerns\Makeable;
use Spatie\DataTransferObject\DataTransferObject;

class Dashboard extends DataTransferObject
{
    use Makeable;

    public string $greeting;

    /** @var \App\DataTransferObjects\Dashboard\Metric[]|array */
    public array $metrics;

    /** @var \App\DataTransferObjects\Dashboard\Metric[]|array */
    public array $pipeline;
}
