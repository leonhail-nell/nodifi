<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\Angle\Enums\AgeTerm;
use App\Quotes\Institutions\Angle\Enums\AssetCategory;
use App\Quotes\Models\Model;

class AngleBaseRate extends Model
{
    protected $casts = [
        'asset_category' => AssetCategory::class,
        'age' => AgeTerm::class,
        'rate' => 'double',
    ];
}
