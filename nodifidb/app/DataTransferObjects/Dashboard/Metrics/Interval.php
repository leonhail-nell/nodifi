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
            'label' => vsprintf('%s %s', [
                $this->interval,
                Str::of($this->unit)->singular()->plural($this->interval)->trim(),
            ]),
            'value' => $this->interval,
            'unit' => (string) Str::of($this->unit)->trim()->ucfirst(),
        ];
    }
}
