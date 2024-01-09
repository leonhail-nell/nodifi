<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects;

use Illuminate\Contracts\Support\Arrayable;

readonly class Partner implements Arrayable
{
    public function __construct(
        public string $emailAddress,
        public string $partnerId,
        public string $brokerageName,
        public bool $isSuspended,
        public string $partnerCompanyId,
        public string $bdm,
    ) {
    }

    public function toArray(): array
    {
        return [
            'emailAddress' => $this->emailAddress,
            'partnerId' => $this->partnerId,
            'brokerageName' => $this->brokerageName,
            'isSuspended' => $this->isSuspended,
            'partnerCompanyId' => $this->partnerCompanyId,
        ];
    }
}
