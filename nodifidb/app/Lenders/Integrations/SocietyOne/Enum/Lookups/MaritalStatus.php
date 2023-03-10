<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum\Lookups;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self defacto()
 * @method static self divorced()
 * @method static self married()
 * @method static self separated()
 * @method static self single()
 * @method static self widowed()
 * @method static bool isDefacto(int|string $value = null)
 * @method static bool isDivorced(int|string $value = null)
 * @method static bool isMarried(int|string $value = null)
 * @method static bool isSeparated(int|string $value = null)
 * @method static bool isSingle(int|string $value = null)
 * @method static bool isWidowed(int|string $value = null)
 */
class MaritalStatus extends Lookup
{
    public static function fromNodifi($enum = null): MaritalStatus
    {
        return parent::fromNodifi($enum) ?? MaritalStatus::single();
    }
}
