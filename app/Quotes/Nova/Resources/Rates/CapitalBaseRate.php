<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class CapitalBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\CapitalBaseRate>
     */
    public static $model = Models\CapitalBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Amount Financed From',
            'Amount Financed To',
            'Term',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
