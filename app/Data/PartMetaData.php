<?php

declare(strict_types=1);

namespace App\Data;

class PartMetaData extends Data
{
    public function __construct(
        public string $purpose = '',
        public string $consolidatedGroupName = '',
    ) {
    }
}
