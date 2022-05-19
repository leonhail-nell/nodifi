<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self licensedBuilder()
 * @method static self ownerBuilder()
 * @method static self unlicensedBuilder()
 *
 * @method static bool isLicensedBuilder(int|string $value = null)
 * @method static bool isOwnerBuilder(int|string $value = null)
 * @method static bool isUnlicensedBuilder(int|string $value = null)
 */
class BuilderType extends Enum
{
    protected static function values(): array
    {
        return [
            'licensedBuilder' => 'Licensed Builder',
            'ownerBuilder' => 'Owner Builder',
            'unlicensedBuilder' => 'Unlicensed Builder',
        ];
    }
}
