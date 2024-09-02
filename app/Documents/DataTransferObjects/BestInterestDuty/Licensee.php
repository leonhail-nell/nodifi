<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\BestInterestDuty;

final readonly class Licensee
{
    public function __construct(
        public string $name,
        public string $fullAddress,
        public string $abn,
        public string $email,
        public ?string $number = null,
    ) {}
}
