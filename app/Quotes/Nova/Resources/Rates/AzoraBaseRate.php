<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class AzoraBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\AzoraBaseRate>
     */
    public static $model = Models\AzoraBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Asset Type',
            'Residence Type',
            'Age Range',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
