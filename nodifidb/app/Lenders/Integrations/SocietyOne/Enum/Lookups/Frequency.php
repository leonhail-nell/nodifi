<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum\Lookups;

use App\Nodifi\Enum\Values\Lookups\Lookup;

class Frequency extends Lookup
{
    public static function fromNodifi($enum = null): static
    {
        return parent::fromNodifi($enum) ?? static::monthly();
    }
}
