<?php

namespace App\Nodifi\Lixi\Concerns;

use Carbon\CarbonImmutable;
use DateTimeImmutable;

trait ParsesDates
{
    public function parseDate(?string $date): ?DateTimeImmutable
    {
        if (blank($date)) {
            return null;
        }

        return CarbonImmutable::parse($date);
    }
}
