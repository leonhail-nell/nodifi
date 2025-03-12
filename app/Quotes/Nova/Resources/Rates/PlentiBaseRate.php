<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class PlentiBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\PlentiBaseRate>
     */
    public static $model = Models\PlentiBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Asset Type',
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
