<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class BrokerContactDetailsData extends Data
{
    /**
     * @param  string[]  $users
     */
    public function __construct(
        public ?string $group = null,
        public array $users = [],
    ) {}
}
