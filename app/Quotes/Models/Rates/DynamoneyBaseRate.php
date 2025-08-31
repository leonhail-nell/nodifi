<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\Dynamoney\Enums\Category;
use App\Quotes\Institutions\Dynamoney\Enums\VehicleAge;
use App\Quotes\Models\Model;

class DynamoneyBaseRate extends Model
{
    protected $casts = [
        'category_type' => Category::class,
        'term' => VehicleAge::class,
        'rate' => 'double',
    ];
}
