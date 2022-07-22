<?php

namespace App\Nodifi\Enum;

use Spatie\Enum\EnumDefinition as BaseEnumDefinition;

class EnumDefinition extends BaseEnumDefinition
{
    public function equals($input): bool
    {
        if ($this->label === $input) {
            return true;
        }

        return parent::equals($input);
    }
}
