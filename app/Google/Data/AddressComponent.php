<?php

declare(strict_types=1);

namespace App\Google\Data;

use App\Data\Data;

class AddressComponent extends Data
{
    public function __construct(
        public string $longText,
        public string $shortText,
        public array $types,
        public string $languageCode,
    ) {
    }

    public function hasType(string $type): bool
    {
        return in_array($type, $this->types);
    }
}
