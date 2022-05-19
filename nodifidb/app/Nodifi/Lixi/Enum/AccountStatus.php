<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self addExisting()
 * @method static self createNew()
 * @method static self upgradeExisting()
 *
 * @method static bool isAddExisting(int|string $value = null)
 * @method static bool isCreateNew(int|string $value = null)
 * @method static bool isUpgradeExisting(int|string $value = null)
 */
class AccountStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'addExisting' => 'Add Existing',
            'createNew' => 'Create New',
            'upgradeExisting' => 'Upgrade Existing',
        ];
    }
}
