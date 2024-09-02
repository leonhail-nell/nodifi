<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\BestInterestDuty;

final readonly class FullTransparencyPartOne
{
    public function __construct(
        public float $originationFee,
        public string $businessName,
    ) {}
}
