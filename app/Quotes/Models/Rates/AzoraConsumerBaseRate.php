<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\AzoraConsumer\Enums\CreditScore;
use App\Quotes\Models\Model;

class AzoraConsumerBaseRate extends Model
{
    protected $casts = [
        'credit_score_range' => CreditScore::class,
        'rate' => 'double',
    ];
}
