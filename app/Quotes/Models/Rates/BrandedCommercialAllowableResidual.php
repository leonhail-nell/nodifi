<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates;

use App\Enums\LoanTerm;
use App\Quotes\Institutions\BrandedCommercial\Enums\AllowableResidualYears;
use App\Quotes\Models\Model;

class BrandedCommercialAllowableResidual extends Model
{
    protected $casts = [
        'years' => AllowableResidualYears::class,
        'term' => LoanTerm::class,
        'rate' => 'double',
    ];
}
