<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\BestInterestDuty;

final readonly class YourBroker
{
    public function __construct(
        public string $clientName,
        public string $brokerName,
        public string $brokerMobile,
    ) {}
}
