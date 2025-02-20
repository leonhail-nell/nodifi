<?php

declare(strict_types=1);

namespace App\Leads\Data;

use App\Data\Data;

class BusinessData extends Data
{
    public function __construct(
        public ?string $name = null,
        public ?string $abn = null,
    ) {}
}
