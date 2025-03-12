<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class FlexiCommercialBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\FlexiCommercialBaseRate>
     */
    public static $model = Models\FlexiCommercialBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Amount Financed Range',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
