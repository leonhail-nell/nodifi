<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Data;

final readonly class OrganisationSearchConfig
{
    public function __construct(
        public string $username,
        public string $password,
        public string $clientCode,
        public string $businessUnitCode,
        public string $securityCode,
        public string $mode,
    ) {}

    public static function make(
        string $username,
        string $password,
        string $clientCode,
        string $businessUnitCode,
        string $securityCode,
        string $mode,
    ): self {
        return new self(
            username: $username,
            password: $password,
            clientCode: $clientCode,
            businessUnitCode: $businessUnitCode,
            securityCode: $securityCode,
            mode: $mode
        );
    }
}
