<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values\Lookups\Plenti;

use App\Nodifi\Enum\Values\Lookups\Lookup;

class Provider extends Lookup
{
    public static function fromNodifi($enum = null): Provider
    {
        return parent::fromNodifi($enum) ?? Provider::Other();
    }
}
