<?php

namespace App\DataTransferObjects;

use Spatie\DataTransferObject\DataTransferObject;

class Dashboard extends DataTransferObject
{
    public string $greeting;

    /** @var \App\DataTransferObjects\Dashboard\Metrics[]|array */
    public array $metrics;

    /** @var \App\DataTransferObjects\Dashboard\Metrics[]|array */
    public array $pipeline;
}
