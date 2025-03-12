<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class AmmfBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\AmmfBaseRate>
     */
    public static $model = Models\AmmfBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Asset Type',
            'Criteria',
            'Amount',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
