<?php

namespace App\Nodifi\SimpleKyc\Concerns;

use Carbon\CarbonInterface;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;

trait ParsesDates
{
    public ?CarbonInterface $effectiveFrom;

    public ?CarbonInterface $effectiveTo;

    public function parseDate(?string $date, ?string $format = null): ?CarbonInterface
    {
        if (blank($date)) {
            return null;
        }

        try {
            return is_null($format) ? Date::parse($date) : Date::createFromFormat($format, $date);
        } catch (InvalidFormatException $e) {
            // no-op
        }

        return null;
    }

    public function parseDateArray(array $parameters): ?CarbonInterface
    {
        if (empty($parameters)) {
            return null;
        }

        if (Arr::has($parameters, ['Hour', 'Minute', 'Second'])) {
            return Date::parse(vsprintf('%s-%s-%s %s:%s:%s', [
                Arr::get($parameters, 'Year'),
                Arr::get($parameters, 'Month'),
                Arr::get($parameters, 'Day'),
                Arr::get($parameters, 'Hour'),
                Arr::get($parameters, 'Minute'),
                Arr::get($parameters, 'Second'),
            ]));
        }

        return Date::parse(vsprintf('%s-%s-%s 00:00:00', [
            Arr::get($parameters, 'Year'),
            Arr::get($parameters, 'Month'),
            Arr::get($parameters, 'Day'),
        ]));
    }
}
