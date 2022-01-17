<?php

namespace App\Nodifi\SimpleKyc\Concerns;

use Carbon\Exceptions\InvalidFormatException;
use DateTime;
use Illuminate\Support\Facades\Date;

trait ParsesDates
{
    public function parseDate(?string $date): ?DateTime
    {
        if (is_null($date)) {
            return null;
        }

        try {
            return Date::parse($date);
        } catch (InvalidFormatException $e) {
            // no-op
        }

        return null;
    }
}
