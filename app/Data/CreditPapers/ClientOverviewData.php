<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class ClientOverviewData extends Data
{
    public function __construct(
        public bool $showPrimaryBorrowerDetails = true,
    ) {}
}
