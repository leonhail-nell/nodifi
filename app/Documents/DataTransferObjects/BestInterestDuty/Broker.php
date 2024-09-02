<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\BestInterestDuty;

final readonly class Broker
{
    public function __construct(
        public Account $account,
        public string $creditType,
        public string $legalEntityName,
        public string $brandingColour,
        public string $documentName,
        public ?string $logoUrl = null,
        public ?Licensee $licensee = null,
    ) {}
}
