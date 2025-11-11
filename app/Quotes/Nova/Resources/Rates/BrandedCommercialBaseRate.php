<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class BrandedCommercialBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\BrandedCommercialBaseRate>
     */
    public static $model = Models\BrandedCommercialBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category Type',
            'Equifax Age Range',
            'Age Range',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
