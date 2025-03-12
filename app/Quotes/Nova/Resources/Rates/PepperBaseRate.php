<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class PepperBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\PepperBaseRate>
     */
    public static $model = Models\PepperBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Tier',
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
