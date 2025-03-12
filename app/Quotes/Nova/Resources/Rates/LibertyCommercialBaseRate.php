<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class LibertyCommercialBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\LibertyCommercialBaseRate>
     */
    public static $model = Models\LibertyCommercialBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Tier',
            'Max LTV',
            'Age',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
