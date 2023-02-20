<?php

namespace App\DataTransferObjects\Dashboard;

use App\DataTransferObjects\Dashboard\Metrics\Interval;
use Spatie\DataTransferObject\DataTransferObject;

class Metric extends DataTransferObject
{
    public Interval $interval;

    public string $label;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'label' => (string) $parameters['label'],
        ]));
    }
}
