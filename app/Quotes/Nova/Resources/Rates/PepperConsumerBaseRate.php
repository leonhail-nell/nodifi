<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class PepperConsumerBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\PepperConsumerBaseRate>
     */
    public static $model = Models\PepperConsumerBaseRate::class;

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
