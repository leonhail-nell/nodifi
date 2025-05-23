<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data;

use Illuminate\Contracts\Support\Arrayable;

final readonly class IdentityData implements Arrayable
{
    public function __construct(
        public string $clientReference,
        public string $clientCode,
        public string $businessUnitCode,
        public string $securityCode,
        public int $version = 1,
    ) {}

    public function toArray(): array
    {
        return [
            'v:clientReference' => $this->clientReference,
            'v:clientCode' => $this->clientCode,
            'v:businessUnitCode' => $this->businessUnitCode,
            'v:securityCode' => $this->securityCode,
            'v:version' => $this->version,
        ];
    }
}
