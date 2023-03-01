<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum\Lookups;

use App\Nodifi\Enum\Values\Lookups\Lookup;

class MaritalStatus extends Lookup
{
    public static function fromNodifi($enum = null): MaritalStatus
    {
        return parent::fromNodifi($enum) ?? MaritalStatus::Single();
    }
}
