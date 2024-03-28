<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use Spatie\LaravelData\Optional;

class CurrentNameData extends Data
{
    public function __construct(
        public string $familyName,
        public string $firstGivenName,
        public Optional|string|null $otherGivenName,
    ) {
        if (blank($otherGivenName)) {
            $this->otherGivenName = Optional::create();
        }
    }
}
