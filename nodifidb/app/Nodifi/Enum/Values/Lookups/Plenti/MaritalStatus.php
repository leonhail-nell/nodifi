<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values\Lookups\Plenti;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self defacto()
 * @method static self married()
 * @method static self other()
 * @method static self single()
 * @method static bool isDefacto(int|string $value = null)
 * @method static bool isMarried(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isSingle(int|string $value = null)
 */
class MaritalStatus extends Lookup
{
    public static function fromNodifi($enum = null): MaritalStatus
    {
        return parent::fromNodifi($enum) ?? MaritalStatus::other();
    }
}
