<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Models\Application\Asset;
use App\Models\Application\Liability;

enum Owner: string
{
    case CoBorrower = 'Co-borrower';

    case Joint = 'Joint';

    case Primary = 'Primary';

    /**
     * @throws \InvalidArgumentException
     */
    public static function fromModel(Asset|Liability $entity): ?self
    {
        return match (true) {
            $entity->people->count() > 1 => self::Joint,
            $entity->people->first()?->isSpouse() => self::CoBorrower,
            ! empty($entity->people->first()) => self::Primary,
            default => null
        };
    }
}
