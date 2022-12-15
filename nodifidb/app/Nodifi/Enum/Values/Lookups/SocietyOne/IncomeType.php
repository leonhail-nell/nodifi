<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values\Lookups\SocietyOne;

use App\Nodifi\Enum\Values\Lookups\Lookup;

class IncomeType extends Lookup
{
    public static function fromNodifi($enum = null): IncomeType
    {
        return parent::fromNodifi($enum) ?? IncomeType::Other();
    }
}
