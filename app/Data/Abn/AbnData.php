<?php

declare(strict_types=1);

namespace App\Data\Abn;

use Spatie\LaravelData\Data;

class AbnData extends Data
{
    public function __construct(
        public string $identifierValue,
        public string $identifierStatus,
    ) {
    }
}
