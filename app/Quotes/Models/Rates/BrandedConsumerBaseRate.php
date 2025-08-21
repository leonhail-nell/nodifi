<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\BrandedConsumer\Enums\AssetCondition;
use App\Quotes\Institutions\BrandedConsumer\Enums\CategoryType;
use App\Quotes\Institutions\BrandedConsumer\Enums\EquifaxScoreRange;
use App\Quotes\Models\Model;

class BrandedConsumerBaseRate extends Model
{
    protected $casts = [
        'category_type' => CategoryType::class,
        'asset_condition' => AssetCondition::class,
        'equifax_score_range' => EquifaxScoreRange::class,
        'rate' => 'double',
    ];
}
