<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class TextData extends Data
{
    public function __construct(
        public string $text = '',
        public bool $enabled = true,
    ) {
    }
}
