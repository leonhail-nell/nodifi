<?php

declare(strict_types=1);

namespace App\Data\Dashboard;

use Illuminate\Support\Str;
use Spatie\LaravelData\Data;

class Interval extends Data
{
    public string $label;

    public function __construct(
        public int $value,
        public string $unit,
    ) {
        $this->label = vsprintf('%s %s', [
            $this->value,
            Str::of($this->unit)->singular()->plural($this->value)->trim()->toString(),
        ]);
        $this->unit = Str::of($this->unit)->trim()->ucfirst()->toString();
    }
}
