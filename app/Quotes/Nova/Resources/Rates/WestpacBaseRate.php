<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class WestpacBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\WestpacBaseRate>
     */
    public static $model = Models\WestpacBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Asset Type',
            'Column',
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
