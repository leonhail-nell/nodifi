<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class MetroBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\MetroBaseRate>
     */
    public static $model = Models\MetroBaseRate::class;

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
