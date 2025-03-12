<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class NowFinanceBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\NowFinanceBaseRate>
     */
    public static $model = Models\NowFinanceBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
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
