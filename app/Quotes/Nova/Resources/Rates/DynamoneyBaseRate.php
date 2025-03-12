<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class DynamoneyBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\DynamoneyBaseRate>
     */
    public static $model = Models\DynamoneyBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Type',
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
