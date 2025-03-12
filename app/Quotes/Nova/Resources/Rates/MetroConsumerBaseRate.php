<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class MetroConsumerBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\MetroConsumerBaseRate>
     */
    public static $model = Models\MetroConsumerBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Tier',
            'Credit Score',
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
