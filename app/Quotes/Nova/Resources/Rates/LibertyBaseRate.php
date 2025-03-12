<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class LibertyBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\LibertyBaseRate>
     */
    public static $model = Models\LibertyBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Row',
            'Risk Grade',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
