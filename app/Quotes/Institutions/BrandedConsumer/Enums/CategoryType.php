<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedConsumer\Enums;

enum CategoryType: string
{
    case AssetBacked = 'Asset Backed';

    case NonAssetBacked = 'Non Asset Backed';

    public static function fromPropertyOwner(bool $isPropertyOwner): self
    {
        return $isPropertyOwner ? self::AssetBacked : self::NonAssetBacked;
    }
}
