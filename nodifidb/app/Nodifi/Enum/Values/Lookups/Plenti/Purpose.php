<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values\Lookups\Plenti;

use App\Nodifi\Enum\Values\Lookups\Lookup;

class Purpose extends Lookup
{
    public static function fromNodifi($enum = null): Purpose
    {
        return parent::fromNodifi($enum) ?? Purpose::Other();
    }
}
