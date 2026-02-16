<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\MoneyTechCommercial\Enums\AssetType;
use App\Quotes\Models\Model;

class MoneyTechCommercialBaseRate extends Model
{
    protected $casts = [
        'asset_type' => AssetType::class,
        'has_property' => 'boolean',
        'rate' => 'double',
    ];
}
