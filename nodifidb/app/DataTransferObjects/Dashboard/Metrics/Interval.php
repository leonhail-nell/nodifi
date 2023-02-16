<?php

namespace App\DataTransferObjects\Dashboard\Metrics;

use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObject;

class Interval extends DataTransferObject
{
    public int $interval;

    public string $unit;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'interval' => (int) $parameters['interval'],
        ]));
    }

    public function toArray(): array
    {
        return [
            'label' => "{$this->interval} {$this->unit}",
            'value' => $this->interval,
            'unit' => (string) Str::of($this->unit)->ucfirst(),
        ];
    }
}
