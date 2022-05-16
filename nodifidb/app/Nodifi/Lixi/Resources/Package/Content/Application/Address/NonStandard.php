<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Address;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NonStandard extends FlexibleDataTransferObject
{
    public ?string $line1;

    public ?string $line2;

    public function formatted(): string
    {
        return trim($this->line1.PHP_EOL.$this->line2);
    }
}
