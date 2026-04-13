<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Quotes\Institutions\AlexBank\Enums\ComprehensiveCreditScoreRange;
use App\Quotes\Institutions\AlexBank\Enums\VehicleAgeTerms;
use App\Quotes\Models\Model;

class AlexBankBaseRate extends Model
{
    protected $table = 'alex_bank_auto_base_rates';

    protected function casts(): array
    {
        return [
            'category' => 'string',
            'comprehensive_credit_score' => ComprehensiveCreditScoreRange::class,
            'age' => VehicleAgeTerms::class,
            'rate' => 'double',
        ];
    }
}
