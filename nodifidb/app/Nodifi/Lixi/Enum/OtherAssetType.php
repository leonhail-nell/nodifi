<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self artWorks()
 * @method static self goodWillOfBusiness()
 * @method static self homeContents()
 * @method static self intellectualProperty()
 * @method static self other()
 * @method static self stockAndInventory()
 *
 * @method static bool isArtWorks(int|string $value = null)
 * @method static bool isGoodWillOfBusiness(int|string $value = null)
 * @method static bool isHomeContents(int|string $value = null)
 * @method static bool isIntellectualProperty(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isStockAndInventory(int|string $value = null)
 */
class OtherAssetType extends Enum
{
    public function asset(): ?string
    {
        return Arr::get([
            'goodWillOfBusiness' => '10-9',
            'homeContents' => '10-6',
        ], $this->label);
    }

    protected static function values(): array
    {
        return [
            'artWorks' => 'Art Works',
            'goodWillOfBusiness' => 'Good Will of Business',
            'homeContents' => 'Home Contents',
            'intellectualProperty' => 'Intellectual Property',
            'other' => 'Other',
            'stockAndInventory' => 'Stock and Inventory',
        ];
    }
}
