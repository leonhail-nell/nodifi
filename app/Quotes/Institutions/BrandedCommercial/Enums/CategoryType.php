<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\BrandedCommercial\Enums;

enum CategoryType: string
{
    case AssetBacked = 'Asset Backed';

    case NonAssetBacked = 'Non Asset Backed';
}
