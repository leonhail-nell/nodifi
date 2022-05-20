<?php

namespace App\Nodifi\Lixi\Resources\Types\Address;

use App\Nodifi\Lixi\LixiDataTransferObject;

class NonStandard extends LixiDataTransferObject
{
    public ?string $line1;

    public ?string $line2;

    public function formatted(): string
    {
        return trim($this->line1.PHP_EOL.$this->line2);
    }
}
