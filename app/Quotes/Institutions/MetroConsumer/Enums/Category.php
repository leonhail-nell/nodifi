<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MetroConsumer\Enums;

enum Category: string
{
    case AssetBackedRates = 'Asset Backed Rates';

    case NonAssetBackedRates = 'Non Asset Backed Rates';
}
