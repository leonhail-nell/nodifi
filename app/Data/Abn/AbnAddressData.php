<?php

declare(strict_types=1);

namespace App\Data\Abn;

use Spatie\LaravelData\Data;

class AbnAddressData extends Data
{
    public function __construct(
        public string $stateCode,
        public string $postcode,
    ) {
    }
}
