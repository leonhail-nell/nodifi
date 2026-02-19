<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class AzoraConsumerBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\AzoraConsumerBaseRate>
     */
    public static $model = Models\AzoraConsumerBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Credit Score',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
