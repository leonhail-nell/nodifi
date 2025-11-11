<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\FinanceOneCommercial\Enums\RateCategory;
use App\Quotes\Models\Model;

class FinanceOneBaseRate extends Model
{
    protected $casts = [
        'category' => RateCategory::class,
        'rate' => 'double',
    ];
}
