<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\MetroConsumer\Enums\Category;
use App\Quotes\Institutions\MetroConsumer\Enums\VehicleAgeRange;
use App\Quotes\Models\Model;

class MetroConsumerBaseRate extends Model
{
    protected $casts = [
        'category' => Category::class,
        'tier' => 'string',
        'credit_score' => 'string',
        'age' => VehicleAgeRange::class,
        'rate' => 'double',
    ];
}
