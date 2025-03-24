<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Engagements\Contacts;

use App\MyCRM\Data;

final class CreatedClientData extends Data
{
    public function __construct(
        public int $id,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            id: (int) $parameters['clientId'],
        );
    }
}
