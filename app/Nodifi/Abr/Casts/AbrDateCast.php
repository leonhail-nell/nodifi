<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Casts;

use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;

class AbrDateCast implements Cast
{
    public function __construct(
        public string $format = 'Y-m-d',
    ) {}

    public function cast(DataProperty $property, mixed $value, array $properties, CreationContext $context): mixed
    {
        if (blank($value)) {
            return null;
        }

        if ($value === '0001-01-01') {
            return null;
        }

        $format = $this->format;

        if (is_array($value) && Arr::has($value, ['Hour', 'Minute', 'Second'])) {
            $format = 'Y-m-d H:i:s';
            $value = vsprintf('%s-%s-%s %s:%s:%s', [
                $value['Year'],
                $value['Month'],
                $value['Day'],
                $value['Hour'],
                $value['Minute'],
                $value['Second'],
            ]);
        }

        return ($date = rescue(fn (): ?CarbonImmutable => Date::createFromFormat($format, $value) ?: null, report: false))
            ? $date->startOfDay()
            : null;
    }
}
