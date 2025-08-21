<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class BrandedConsumerBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\BrandedConsumerBaseRate>
     */
    public static $model = Models\BrandedConsumerBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category Type',
            'Asset Condition',
            'Equifax Score Range',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
