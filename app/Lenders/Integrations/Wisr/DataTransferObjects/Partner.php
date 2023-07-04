<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects;

readonly class Partner
{
    public function __construct(
        public string $emailAddress,
        public string $partnerId,
        public string $brokerageName,
        public bool $isSuspended,
        public string $bdm,
        public string $partnerCompanyId,
    ) {
    }
}
