<?php

namespace App\Nodifi\SimpleKyc\Concerns;

use Carbon\CarbonInterface;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Facades\Date;

trait ParsesDates
{
    public function parseDate(?string $date, ?string $format = null): ?CarbonInterface
    {
        if (is_null($date)) {
            return null;
        }

        try {
            return is_null($format) ? Date::parse($date) : Date::createFromFormat($format, $date);
        } catch (InvalidFormatException $e) {
            // no-op
        }

        return null;
    }
}
