<?php

declare(strict_types=1);

namespace App\Leads\Data;

use App\Data\Data;

class AddressData extends Data
{
    public function __construct(
        public ?string $suburb = null,
        public ?string $state = null,
        public ?string $postcode = null,
    ) {}
}
