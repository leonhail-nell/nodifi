<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\WisrAuto\Enums\AgeRange;
use App\Quotes\Institutions\WisrAuto\Enums\CategoryType;
use App\Quotes\Institutions\WisrAuto\Enums\CreditScoreRange;
use App\Quotes\Models\Model;

class WisrAutoBaseRate extends Model
{
    protected $table = 'wisrauto_base_rates';

    protected function casts(): array
    {
        return [
            'category' => CategoryType::class,
            'credit_score' => CreditScoreRange::class,
            'age' => AgeRange::class,
            'rate' => 'double',
        ];
    }
}
