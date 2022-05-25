<?php

namespace App\Nodifi\Lixi\Resources\Contracts;

use Carbon\CarbonImmutable;

interface Income
{
    public function endDate(): ?CarbonImmutable;

    /** @return float|int|null */
    public function profitBeforeTax();

    public function startDate(): ?CarbonImmutable;
}
