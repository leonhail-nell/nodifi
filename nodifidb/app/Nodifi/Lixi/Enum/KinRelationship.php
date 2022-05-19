<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self child()
 * @method static self friend()
 * @method static self grandparent()
 * @method static self otherRelative()
 * @method static self parent()
 * @method static self sibling()
 * @method static self spouse()
 *
 * @method static bool isChild(int|string $value = null)
 * @method static bool isFriend(int|string $value = null)
 * @method static bool isGrandparent(int|string $value = null)
 * @method static bool isOtherRelative(int|string $value = null)
 * @method static bool isParent(int|string $value = null)
 * @method static bool isSibling(int|string $value = null)
 * @method static bool isSpouse(int|string $value = null)
 */
class KinRelationship extends Enum
{
    protected static function values(): array
    {
        return [
            'child' => 'Child',
            'friend' => 'Friend',
            'grandparent' => 'Grandparent',
            'otherRelative' => 'Other Relative',
            'parent' => 'Parent',
            'sibling' => 'Sibling',
            'spouse' => 'Spouse',
        ];
    }
}
