<?php

namespace App\Nodifi\Lixi\Concerns;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;

trait ParsesDates
{
    public function parseDate(?string $date): ?Carbon
    {
        if (blank($date)) {
            return null;
        }

        return Date::parse($date);
    }
}
