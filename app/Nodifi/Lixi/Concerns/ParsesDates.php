<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Concerns;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

trait ParsesDates
{
    public function parseDate(?string $date): ?CarbonInterface
    {
        if (blank($date)) {
            return null;
        }

        return Date::parse($date);
    }
}
