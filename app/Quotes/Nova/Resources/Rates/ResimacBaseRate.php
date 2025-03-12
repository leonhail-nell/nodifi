<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class ResimacBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\ResimacBaseRate>
     */
    public static $model = Models\ResimacBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Loan Size',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
