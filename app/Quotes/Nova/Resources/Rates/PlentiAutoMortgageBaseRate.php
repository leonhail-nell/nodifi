<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class PlentiAutoMortgageBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\PlentiAutoMortgageBaseRate>
     */
    public static $model = Models\PlentiAutoMortgageBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Tier',
            'Vehicle Age',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
