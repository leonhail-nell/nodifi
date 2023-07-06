<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

readonly class Referrer
{
    public function __construct(
        public string $name,
        public int $comissionPlanFee,
    ) {
    }
}
