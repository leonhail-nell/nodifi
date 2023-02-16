<?php

namespace App\DataTransferObjects;

use Spatie\DataTransferObject\DataTransferObject;

class Dashboard extends DataTransferObject
{
    public string $greeting;

    /** @var \App\DataTransferObjects\Dashboard\Metric[]|array */
    public array $metrics;

    /** @var \App\DataTransferObjects\Dashboard\Metric[]|array */
    public array $pipeline;
}
