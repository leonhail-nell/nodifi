<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class MorrisBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\MorrisBaseRate>
     */
    public static $model = Models\MorrisBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Product',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
