<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class SelfcoBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\SelfcoBaseRate>
     */
    public static $model = Models\SelfcoBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Sub Category',
            'Asset Type',
            'Max Term',
            'Max Lend',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
