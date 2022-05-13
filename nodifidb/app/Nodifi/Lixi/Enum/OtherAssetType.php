<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self artWorks()
 * @method static self goodWillofBusiness()
 * @method static self homeContents()
 * @method static self intellectualProperty()
 * @method static self other()
 * @method static self stockandInventory()
 *
 * @method static self isArtWorks(int|string $value = null)
 * @method static self isGoodWillofBusiness(int|string $value = null)
 * @method static self isHomeContents(int|string $value = null)
 * @method static self isIntellectualProperty(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isStockandInventory(int|string $value = null)
 */
class OtherAssetType extends Enum
{
    protected static function values(): array
    {
        return [
            'artWorks' => 'Art Works',
            'goodWillofBusiness' => 'Good Will of Business',
            'homeContents' => 'Home Contents',
            'intellectualProperty' => 'Intellectual Property',
            'other' => 'Other',
            'stockandInventory' => 'Stock and Inventory',
        ];
    }
}
