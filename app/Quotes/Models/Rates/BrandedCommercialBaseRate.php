<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\BrandedCommercial\Enums\AgeRange;
use App\Quotes\Institutions\BrandedCommercial\Enums\CategoryType;
use App\Quotes\Institutions\BrandedCommercial\Enums\EquifaxScoreRange;
use App\Quotes\Models\Model;

class BrandedCommercialBaseRate extends Model
{
    protected $casts = [
        'category_type' => CategoryType::class,
        'equifax_score_range' => EquifaxScoreRange::class,
        'age_range' => AgeRange::class,
        'rate' => 'double',
    ];
}
