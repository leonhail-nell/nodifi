<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self artWorks()
 * @method static self goodWillOfBusiness()
 * @method static self homeContents()
 * @method static self intellectualProperty()
 * @method static self other()
 * @method static self stockAndInventory()
 * @method static bool isArtWorks(int|string $value = null)
 * @method static bool isGoodWillOfBusiness(int|string $value = null)
 * @method static bool isHomeContents(int|string $value = null)
 * @method static bool isIntellectualProperty(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isStockAndInventory(int|string $value = null)
 */
class OtherAssetType extends Enum
{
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

    public function assetKind(): ?string
    {
        return [
            'artWorks' => '10-26',
            'goodWillOfBusiness' => '10-9',
            'homeContents' => '10-6',
            'intellectualProperty' => '10-9',
            'other' => '10-26',
            'stockAndInventory' => '10-30',
        ][$this->label] ?? null;
    }
}
