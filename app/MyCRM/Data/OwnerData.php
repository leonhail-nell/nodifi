<?php

declare(strict_types=1);

namespace App\MyCRM\Data;

use App\MyCRM\Data;
use App\MyCRM\Enums\ContactType;

final class OwnerData extends Data
{
    public function __construct(
        public readonly int $id,
        public ContactType $type,
    ) {}

    public function toArray(): array
    {
        return [
            'borrowerId' => $this->id,
            'type' => $this->type->value,
        ];
    }
}
