<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\AzoraCommercial\Enums\AgeRange;
use App\Quotes\Institutions\AzoraCommercial\Enums\AssetType;
use App\Quotes\Institutions\AzoraCommercial\Enums\ResidenceType;
use App\Quotes\Models\Model;

class AzoraBaseRate extends Model
{
    protected $casts = [
        'asset_type' => AssetType::class,
        'residence_type' => ResidenceType::class,
        'age_range' => AgeRange::class,
        'rate' => 'double',
    ];
}
