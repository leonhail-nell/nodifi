<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values\Lookups\SocietyOne;

use App\Nodifi\Enum\Values\Lookups\Lookup;

class Frequency extends Lookup
{
    public static function fromNodifi($enum = null): Frequency
    {
        return parent::fromNodifi($enum) ?? Frequency::Monthly();
    }
}
