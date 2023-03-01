<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum\Lookups;

use App\Nodifi\Enum\Values\Lookups\Lookup;

class Purpose extends Lookup
{
    public static function fromNodifi($enum = null): Purpose
    {
        return parent::fromNodifi($enum) ?? Purpose::OtherPurposes();
    }
}
