<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Health;

use App\MyCRM\Data;

final class PingData extends Data
{
    public function __construct(
        public readonly bool $success,
        public readonly ?int $onBehalfOfUserId = null,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            success: $parameters['success'] ?? false,
            onBehalfOfUserId: $parameters['onBehalfOfUserId'] ?? null,
        );
    }
}
