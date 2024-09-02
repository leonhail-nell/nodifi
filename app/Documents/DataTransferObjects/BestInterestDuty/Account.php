<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\BestInterestDuty;

final readonly class Account
{
    public function __construct(
        public string $name,
        public string $partnerName,
        public string $fullAddress,
        public string $creditAuthDetails,
        public string $abn,
    ) {}
}
