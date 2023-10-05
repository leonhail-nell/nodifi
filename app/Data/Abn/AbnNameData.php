<?php

declare(strict_types=1);

namespace App\Data\Abn;

use Spatie\LaravelData\Data;

class AbnNameData extends Data
{
    public function __construct(
        public string $organisationName,
        public string $score,
        public string $isCurrentIndicator,
    ) {
    }
}
