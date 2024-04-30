<?php

declare(strict_types=1);

namespace App\Data\CommercialScenarios;

use App\Data\Data;

class SecurityData extends Data
{
    public function __construct(
        public string $key,
        public string $description = '',
    ) {
    }

    public function withKey(string $key): self
    {
        return new static(
            key: $key,
            description: $this->description
        );
    }
}
