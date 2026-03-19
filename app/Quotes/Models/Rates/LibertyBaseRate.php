<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\Liberty\Enums\AssetAge;
use App\Quotes\Institutions\Liberty\Enums\AssetType;
use App\Quotes\Institutions\Liberty\Enums\Category;
use App\Quotes\Institutions\Liberty\Enums\RiskGrade;
use App\Quotes\Models\Model;

class LibertyBaseRate extends Model
{
    protected $casts = [
        'category' => Category::class,
        'asset_type' => AssetType::class,
        'asset_broker' => 'boolean',
        'row' => AssetAge::class,
        'risk_grade' => RiskGrade::class,
        'rate' => 'double',
    ];
}
